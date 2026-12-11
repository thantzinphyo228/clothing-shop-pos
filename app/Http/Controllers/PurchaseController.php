<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockMovement;
use App\Models\InventoryLayer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('supplier')
            ->latest()
            ->paginate(10);

        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
            'items.*.discount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $headerDiscount = $validated['discount'] ?? 0;
        $tax = $validated['tax'] ?? 0;
        $paidAmount = $validated['paid_amount'];

        $subtotal = 0;
        $itemDiscount = 0;

        foreach ($validated['items'] as $item) {
            $subtotal += $item['quantity'] * $item['unit_cost'];
            $itemDiscount += $item['discount'] ?? 0;
        }

        $totalAmount = $subtotal - $itemDiscount - $headerDiscount + $tax;

        if ($totalAmount < 0) {
            return back()
                ->withInput()
                ->withErrors(['discount' => 'Discount cannot exceed the purchase amount.']);
        }

        if ($paidAmount > $totalAmount) {
            return back()
                ->withInput()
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
            $purchase = Purchase::create([
                'purchase_number' => 'PUR-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'supplier_id' => $validated['supplier_id'] ?? null,
                'purchase_date' => $validated['purchase_date'],
                'subtotal' => $subtotal,
                'discount' => $itemDiscount + $headerDiscount,
                'tax' => $tax,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'due_amount' => $totalAmount - $paidAmount,
                'status' => 'received',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                $quantity = $item['quantity'];
                $unitCost = $item['unit_cost'];
                $discount = $item['discount'] ?? 0;

                $stockBefore = $product->stock_quantity;
                $stockAfter = $stockBefore + $quantity;

                $totalCost = ($quantity * $unitCost) - $discount;

                $purchaseItem = PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_cost' => $unitCost,
                    'discount' => $discount,
                    'total_cost' => $totalCost,
                ]);

                $effectiveUnitCost = $totalCost / $quantity;

                InventoryLayer::create([
                    'product_id' => $product->id,
                    'purchase_item_id' => $purchaseItem->id,
                    'original_quantity' => $quantity,
                    'remaining_quantity' => $quantity,
                    'unit_cost' => $effectiveUnitCost,
                    'cost_known' => true,
                    'received_date' => $validated['purchase_date'],
                ]);

                $product->update([
                    'stock_quantity' => $stockAfter,
                    'purchase_price' => $unitCost,
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'movement_type' => 'purchase',
                    'quantity' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference_type' => 'purchase',
                    'reference_id' => $purchase->id,
                    'notes' => 'Stock added from purchase ' . $purchase->purchase_number,
                ]);
            }
        });

        return redirect()
            ->route('purchases.index')
            ->with('success', 'Purchase created successfully.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load('supplier', 'items.product');

        return view('purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase)
    {
        return redirect()
            ->route('purchases.index')
            ->with('error', 'Purchase editing is not available yet.');
    }

    public function update(Request $request, Purchase $purchase)
    {
        return redirect()
            ->route('purchases.index')
            ->with('error', 'Purchase updating is not available yet.');
    }

    public function destroy(Purchase $purchase)
    {
        return redirect()
            ->route('purchases.index')
            ->with('error', 'Purchase deletion is disabled to protect stock records.');
    }
}
