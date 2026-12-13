@extends('layouts.app')

@section('title', 'Dashboard - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Dashboard
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Clothing shop business overview, daily performance &amp; recent activity.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 bg-white border border-slate-200 px-3.5 py-2.5 rounded-xl">
                <i data-lucide="calendar" class="w-4 h-4 text-indigo-600"></i>
                <span>{{ now()->format('d M Y') }}</span>
            </div>

            <a href="{{ route('sales.create') }}"
               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition">

                <i data-lucide="plus" class="w-4 h-4"></i>

                New Sale

            </a>
        </div>

    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Business Overview -->
    <div class="space-y-3">
        <h2 class="text-base font-semibold text-slate-900">
            Business Overview
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

            <!-- Total Products -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-slate-500">Total Products</span>
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <i data-lucide="package" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-slate-900">
                    {{ number_format($totalProducts) }}
                </p>
            </div>

            <!-- Total Customers -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-slate-500">Total Customers</span>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-slate-900">
                    {{ number_format($totalCustomers) }}
                </p>
            </div>

            <!-- Total Suppliers -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-slate-500">Total Suppliers</span>
                    <div class="w-10 h-10 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                        <i data-lucide="factory" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-slate-900">
                    {{ number_format($totalSuppliers) }}
                </p>
            </div>

            <!-- Total Sales -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-slate-500">Total Sales</span>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-slate-900 break-all">
                    {{ number_format($totalSales, 2) }}
                </p>
            </div>

            <!-- Total Purchases -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-slate-500">Total Purchases</span>
                    <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-slate-900 break-all">
                    {{ number_format($totalPurchases, 2) }}
                </p>
            </div>

            <!-- Total Expenses -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-slate-500">Total Expenses</span>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i data-lucide="receipt" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-slate-900 break-all">
                    {{ number_format($totalExpenses, 2) }}
                </p>
            </div>

        </div>
    </div>

    <!-- Today's Summary -->
    <div class="space-y-3">
        <h2 class="text-base font-semibold text-slate-900">
            Today's Summary
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Today's Sales</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1.5 break-all">
                        {{ number_format($todaySales, 2) }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i data-lucide="trending-up" class="w-6 h-6"></i>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Today's Expenses</p>
                    <p class="text-2xl font-bold text-rose-600 mt-1.5 break-all">
                        {{ number_format($todayExpenses, 2) }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <i data-lucide="trending-down" class="w-6 h-6"></i>
                </div>
            </div>

        </div>
    </div>

    <!-- Low Stock Products -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                <h2 class="font-semibold text-slate-900">
                    Low Stock Products
                </h2>
            </div>

            <a href="{{ route('products.index') }}"
               class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 transition">
                View all
            </a>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <th class="py-4 px-6">Product</th>
                        <th class="py-4 px-6">SKU</th>
                        <th class="py-4 px-6">Current Stock</th>
                        <th class="py-4 px-6">Minimum Stock</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 text-sm">

                    @forelse($lowStockProducts as $product)

                        <tr class="hover:bg-slate-50">

                            <td class="py-4 px-6 font-semibold text-slate-900">
                                {{ $product->name }}
                            </td>

                            <td class="py-4 px-6 font-mono text-xs text-slate-500">
                                {{ $product->sku }}
                            </td>

                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">
                                    {{ $product->stock_quantity }}
                                </span>
                            </td>

                            <td class="py-4 px-6 text-slate-600">
                                {{ $product->min_stock_level }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400">
                                No low stock products.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    <!-- Latest Sales & Latest Purchases -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <!-- Latest Sales -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">
                    Latest Sales
                </h2>

                <a href="{{ route('sales.index') }}"
                   class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 transition">
                    View all
                </a>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                            <th class="py-4 px-5">Sale #</th>
                            <th class="py-4 px-5">Customer</th>
                            <th class="py-4 px-5">Date</th>
                            <th class="py-4 px-5 text-right">Amount</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 text-sm">

                        @forelse($latestSales as $sale)

                            <tr class="hover:bg-slate-50">

                                <td class="py-4 px-5 font-mono text-xs font-semibold text-indigo-600 whitespace-nowrap">
                                    {{ $sale->sale_number }}
                                </td>

                                <td class="py-4 px-5 font-medium text-slate-900">
                                    {{ $sale->customer->name ?? 'Walk-in Customer' }}
                                </td>

                                <td class="py-4 px-5 text-slate-500 text-xs whitespace-nowrap">
                                    {{ $sale->sale_date }}
                                </td>

                                <td class="py-4 px-5 font-semibold text-emerald-600 text-right whitespace-nowrap">
                                    {{ number_format($sale->total_amount, 2) }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="py-12 text-center text-slate-400">
                                    No sales recorded.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <!-- Latest Purchases -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">
                    Latest Purchases
                </h2>

                <a href="{{ route('purchases.index') }}"
                   class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 transition">
                    View all
                </a>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                            <th class="py-4 px-5">Purchase #</th>
                            <th class="py-4 px-5">Supplier</th>
                            <th class="py-4 px-5">Date</th>
                            <th class="py-4 px-5 text-right">Amount</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 text-sm">

                        @forelse($latestPurchases as $purchase)

                            <tr class="hover:bg-slate-50">

                                <td class="py-4 px-5 font-mono text-xs font-semibold text-indigo-600 whitespace-nowrap">
                                    {{ $purchase->purchase_number }}
                                </td>

                                <td class="py-4 px-5 font-medium text-slate-900">
                                    {{ $purchase->supplier->name ?? 'N/A' }}
                                </td>

                                <td class="py-4 px-5 text-slate-500 text-xs whitespace-nowrap">
                                    {{ $purchase->purchase_date }}
                                </td>

                                <td class="py-4 px-5 font-semibold text-slate-900 text-right whitespace-nowrap">
                                    {{ number_format($purchase->total_amount, 2) }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="py-12 text-center text-slate-400">
                                    No purchases recorded.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </div>

@endsection