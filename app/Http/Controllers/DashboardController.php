<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Expense;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $totalSuppliers = Supplier::count();

        $totalSales = Sale::sum('total_amount');
        $totalPurchases = Purchase::sum('total_amount');
        $totalExpenses = Expense::sum('amount');

        $todaySales = Sale::whereDate('sale_date', today())
            ->sum('total_amount');

        $todayExpenses = Expense::whereDate('expense_date', today())
            ->sum('amount');

        $lowStockProducts = Product::whereColumn(
            'stock_quantity',
            '<=',
            'min_stock_level'
        )->where('is_active', true)
            ->orderBy('stock_quantity')
            ->get();

        $latestSales = Sale::with('customer')
            ->latest()
            ->take(5)
            ->get();

        $latestPurchases = Purchase::with('supplier')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCustomers',
            'totalSuppliers',
            'totalSales',
            'totalPurchases',
            'totalExpenses',
            'todaySales',
            'todayExpenses',
            'lowStockProducts',
            'latestSales',
            'latestPurchases'
        ));
    }
}
