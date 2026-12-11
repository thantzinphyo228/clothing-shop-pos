<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\StockMovement;
use App\Models\InventoryLayer;
use App\Models\SaleItemCostAllocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('customer')
            ->latest()
            ->paginate(10);

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('sales.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'sale_date' => ['required', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $headerDiscount = $validated['discount'] ?? 0;
        $tax = $validated['tax'] ?? 0;
        $paidAmount = $validated['paid_amount'];

        $subtotal = 0;
        $itemDiscount = 0;

        foreach ($validated['items'] as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
            $itemDiscount += $item['discount'] ?? 0;
        }

        $totalAmount = $subtotal - $itemDiscount
            - $headerDiscount + $tax;

        if ($totalAmount < 0) {
            return back()->withInput()
                ->withErrors(['discount' => 'Discount cannot exceed the sale amount.']);
        }

        if ($paidAmount > $totalAmount) {
            return back()->withInput()
                ->withErrors(['paid_amount' => 'Paid amount cannot exceed total amount.']);
        }

        DB::transaction(function () use (
            $validated,
            $subtotal,
            $itemDiscount,
            $headerDiscount,
            $tax,
            $totalAmount,
            $paidAmount
        ) {
            $sale = Sale::create([
                'sale_number' => 'SAL-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'customer_id' => $validated['customer_id'] ?? null,
                'sale_date' => $validated['sale_date'],
                'subtotal' => $subtotal,
                'discount' => $itemDiscount + $headerDiscount,
                'tax' => $tax,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'due_amount' => $totalAmount - $paidAmount,
                'status' => 'completed',
                'notes' => $validated['notes'] ?? null,
            ]);

            if (!empty($validated['customer_id']) && $sale->due_amount > 0) {
                Customer::whereKey($validated['customer_id'])
                    ->increment('total_due', $sale->due_amount);
            }
            
            
            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = $item['quantity'];
                $unitPrice = $item['unit_price'];
                $discount = $item['discount'] ?? 0;

                if ($product->stock_quantity < $quantity) {
                    throw new \RuntimeException(
                        'Insufficient stock for product: ' . $product->name
                    );
                }

                $stockBefore = $product->stock_quantity;
                $stockAfter = $stockBefore - $quantity;

                $totalCost = ($quantity * $unitPrice) - $discount;

                $saleItem = SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount' => $discount,
                    'total_price' => $totalCost,
                ]);

                // FIFO Cost Allocation
                $remainingToAllocate = $quantity;

                $layers = InventoryLayer::where('product_id', $product->id)
                    ->where('remaining_quantity', '>', 0)
                    ->orderBy('received_date')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                foreach ($layers as $layer) {
                    if ($remainingToAllocate <= 0) {
                        break;
                    }

                    $allocatedQuantity = min(
                        $remainingToAllocate,
                        $layer->remaining_quantity
                    );

                    $allocationTotalCost = $layer->cost_known
                        ? round($allocatedQuantity * (float) $layer->unit_cost, 2)
                        : null;

                    SaleItemCostAllocation::create([
                        'sale_item_id' => $saleItem->id,
                        'inventory_layer_id' => $layer->id,
                        'quantity' => $allocatedQuantity,
                        'unit_cost' => $layer->cost_known
                            ? $layer->unit_cost
                            : null,
                        'cost_known' => $layer->cost_known,
                        'total_cost' => $allocationTotalCost,
                    ]);

                    $layer->decrement(
                        'remaining_quantity',
                        $allocatedQuantity
                    );

                    $remainingToAllocate -= $allocatedQuantity;
                }

                if ($remainingToAllocate > 0) {
                    throw new \RuntimeException(
                        'Inventory layers do not match stock quantity for product: '
                        . $product->name
                    );
                }

                $product->update([
                    'stock_quantity' => $stockAfter,
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'movement_type' => 'sale',
                    'quantity' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference_type' => 'sale',
                    'reference_id' => $sale->id,
                    'notes' => 'Stock deducted from sale ' . $sale->sale_number,
                ]);
            }

        });

        return redirect()
            ->route('sales.index')
            ->with('success', 'Sale created successfully.');
    }

    public function show(Sale $sale)
    {
        $sale->load('customer', 'items.product');

        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        return redirect()
            ->route('sales.index')
            ->with('error', 'Sale editing is not available yet.');
    }

    public function update(Request $request, Sale $sale)
    {
        return redirect()
            ->route('sales.index')
            ->with('error', 'Sale updating is not available yet.');
    }

    public function destroy(Sale $sale)
    {
        return redirect()
            ->route('sales.index')
            ->with('error', 'Sale deletion is disabled to protect stock records.');
    }
}
