<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;
use App\Exports\ReportsExport;
use Maatwebsite\Excel\Facades\Excel;
class ReportController extends Controller
{
    
    private function getCostSummary(
        ?string $startDate = null,
        ?string $endDate = null
    ): array {
        $allocationQuery = DB::table('sale_item_cost_allocations as allocations')
            ->join('sale_items', 'sale_items.id', '=', 'allocations.sale_item_id')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id');

        $salesQuery = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id');

        if ($startDate) {
            $allocationQuery->whereDate('sales.sale_date', '>=', $startDate);
            $salesQuery->whereDate('sales.sale_date', '>=', $startDate);
        }

        if ($endDate) {
            $allocationQuery->whereDate('sales.sale_date', '<=', $endDate);
            $salesQuery->whereDate('sales.sale_date', '<=', $endDate);
        }

        $totalSoldQuantity = (int) $salesQuery
            ->sum('sale_items.quantity');

        $allocatedQuantity = (int) (clone $allocationQuery)
            ->sum('allocations.quantity');

        $result = $allocationQuery->selectRaw('
            COALESCE(SUM(
                CASE
                    WHEN allocations.cost_known = 1
                    THEN allocations.total_cost
                    ELSE 0
                END
            ), 0) as known_cogs,

            COALESCE(SUM(
                CASE
                    WHEN allocations.cost_known = 0
                    THEN allocations.quantity
                    ELSE 0
                END
            ), 0) as unknown_allocated_quantity,

            COALESCE(SUM(
                CASE
                    WHEN allocations.cost_known = 1
                    THEN (sale_items.total_price / sale_items.quantity)
                        * allocations.quantity
                    ELSE 0
                END
            ), 0) as known_cost_sales_revenue
        ')->first();

        $knownCogs = (float) $result->known_cogs;
        $knownSalesRevenue = (float) $result->known_cost_sales_revenue;

        $unknownQuantity = (int) $result->unknown_allocated_quantity
            + max(0, $totalSoldQuantity - $allocatedQuantity);

        return [
            'known_cogs' => $knownCogs,
            'unknown_cost_quantity' => $unknownQuantity,
            'known_cost_sales_revenue' => $knownSalesRevenue,
            'known_cost_gross_profit' => $knownSalesRevenue - $knownCogs,
            'has_unknown_cost' => $unknownQuantity > 0,
        ];
    }


    public function index()
    {
        // Overall Summary
        $totalSales = Sale::sum('total_amount');
        $totalPurchases = Purchase::sum('total_amount');
        $totalExpenses = Expense::sum('amount');

        $overallCostSummary = $this->getCostSummary();
        $overallCostSummary['net_profit'] =
            $overallCostSummary['known_cost_gross_profit'] - $totalExpenses;

        // Today's Summary
        $todaySales = Sale::whereDate('sale_date', today())
            ->sum('total_amount');

        $todayPurchases = Purchase::whereDate('purchase_date', today())
            ->sum('total_amount');

        $todayExpenses = Expense::whereDate('expense_date', today())
            ->sum('amount');

        $todayCostSummary = $this->getCostSummary(
            today()->toDateString(),
            today()->toDateString()        
        );
        $todayCostSummary['net_profit'] =
            $todayCostSummary['known_cost_gross_profit'] - $todayExpenses;

        // This Month's Summary
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $monthSales = Sale::whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->sum('total_amount');

        $monthPurchases = Purchase::whereMonth('purchase_date', now()->month)
            ->whereYear('purchase_date', now()->year)
            ->sum('total_amount');

        $monthExpenses = Expense::whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        $monthCostSummary = $this->getCostSummary(
            $monthStart,
            $monthEnd
        );
        $monthCostSummary['net_profit'] =
            $monthCostSummary['known_cost_gross_profit'] - $monthExpenses;

        return view('reports.index', compact(
            'totalSales',
            'totalPurchases',
            'totalExpenses',
            'todaySales',
            'todayPurchases',
            'todayExpenses',
            'monthSales',
            'monthPurchases',
            'monthExpenses',
            'overallCostSummary',
            'todayCostSummary',
            'monthCostSummary'
        ));
    }

    public function export()
    {
        // Overall Summary
        $totalSales = Sale::sum('total_amount');
        $totalPurchases = Purchase::sum('total_amount');
        $totalExpenses = Expense::sum('amount');

        $overallCostSummary = $this->getCostSummary();

        $overallCostSummary['net_profit'] =
            $overallCostSummary['known_cost_gross_profit'] - $totalExpenses;

        // Today's Summary
        $todaySales = Sale::whereDate('sale_date', today())
            ->sum('total_amount');

        $todayPurchases = Purchase::whereDate('purchase_date', today())
            ->sum('total_amount');

        $todayExpenses = Expense::whereDate('expense_date', today())
            ->sum('amount');

        $todayCostSummary = $this->getCostSummary(
            today()->toDateString(),
            today()->toDateString()
        );

        $todayCostSummary['net_profit'] =
            $todayCostSummary['known_cost_gross_profit'] - $todayExpenses;

        // This Month's Summary
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $monthSales = Sale::whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->sum('total_amount');

        $monthPurchases = Purchase::whereMonth('purchase_date', now()->month)
            ->whereYear('purchase_date', now()->year)
            ->sum('total_amount');

        $monthExpenses = Expense::whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        $monthCostSummary = $this->getCostSummary(
            $monthStart,
            $monthEnd
        );

        $monthCostSummary['net_profit'] =
            $monthCostSummary['known_cost_gross_profit'] - $monthExpenses;

        // Prepare Excel Data
        $reportData = [
            'overall' => array_merge($overallCostSummary, [
                'sales_revenue' => $totalSales,
                'purchases' => $totalPurchases,
                'expenses' => $totalExpenses,
            ]),

            'today' => array_merge($todayCostSummary, [
                'sales_revenue' => $todaySales,
                'purchases' => $todayPurchases,
                'expenses' => $todayExpenses,
            ]),

            'month' => array_merge($monthCostSummary, [
                'sales_revenue' => $monthSales,
                'purchases' => $monthPurchases,
                'expenses' => $monthExpenses,
            ]),
        ];

        return Excel::download(
            new ReportsExport($reportData),
            'clothing_shop_business_report.xlsx'
        );
    }
}
