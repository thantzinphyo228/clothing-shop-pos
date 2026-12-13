@extends('layouts.app')

@section('title', 'Business Reports - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Business Reports
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Financial overview, profit &amp; loss, and daily/monthly performance.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('reports.export') }}"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition">

                <i data-lucide="download" class="w-4 h-4"></i>

                Download Excel Report

            </a>

            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">

                <i data-lucide="arrow-left" class="w-4 h-4"></i>

                Back to Dashboard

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

    <!-- Overall Business Summary KPI Cards -->
    <div>
        <h2 class="text-base font-semibold text-slate-900 mb-3">
            Overall Business Summary
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 lg:gap-6">

            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500">Total Sales</span>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="trending-up" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-slate-900 mt-3">
                    {{ number_format($totalSales, 2) }}
                </p>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500">Total Purchases</span>
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-slate-900 mt-3">
                    {{ number_format($totalPurchases, 2) }}
                </p>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500">Total Expenses</span>
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <i data-lucide="wallet" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-2xl font-bold text-rose-600 mt-3">
                    {{ number_format($totalExpenses, 2) }}
                </p>
            </div>

        </div>
    </div>

    <!-- Overall Profit & Loss Summary -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <h2 class="font-semibold text-slate-900">
                Overall Profit &amp; Loss Summary
            </h2>

            @if ($overallCostSummary['has_unknown_cost'])
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    Incomplete - Some inventory costs are unknown
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Complete - All sold inventory costs are known
                </span>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-200">
                    <tr class="hover:bg-slate-50">
                        <th class="py-3.5 px-6 font-semibold text-slate-600 w-1/2">Known Cost of Goods Sold (COGS)</th>
                        <td class="py-3.5 px-6 font-semibold text-slate-900 text-right">
                            {{ number_format($overallCostSummary['known_cogs'], 2) }}
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50">
                        <th class="py-3.5 px-6 font-semibold text-slate-600">Known Cost Sales Revenue</th>
                        <td class="py-3.5 px-6 font-semibold text-slate-900 text-right">
                            {{ number_format($overallCostSummary['known_cost_sales_revenue'], 2) }}
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50">
                        <th class="py-3.5 px-6 font-semibold text-slate-600">Gross Profit (Known Cost Only)</th>
                        <td class="py-3.5 px-6 font-semibold text-emerald-600 text-right">
                            {{ number_format($overallCostSummary['known_cost_gross_profit'], 2) }}
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50">
                        <th class="py-3.5 px-6 font-semibold text-slate-600">Total Expenses</th>
                        <td class="py-3.5 px-6 font-semibold text-rose-600 text-right">
                            {{ number_format($totalExpenses, 2) }}
                        </td>
                    </tr>

                    <tr class="bg-slate-50">
                        <th class="py-4 px-6 font-bold text-slate-900">Net Profit (Known Cost Only)</th>
                        <td class="py-4 px-6 font-bold text-right {{ $overallCostSummary['has_unknown_cost'] ? 'text-amber-600' : 'text-indigo-600' }}">
                            @if ($overallCostSummary['has_unknown_cost'])
                                Not Final
                            @else
                                {{ number_format($overallCostSummary['net_profit'], 2) }}
                            @endif
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50">
                        <th class="py-3.5 px-6 font-semibold text-slate-600">Unknown Cost Quantity</th>
                        <td class="py-3.5 px-6 font-medium text-slate-700 text-right">
                            {{ number_format($overallCostSummary['unknown_cost_quantity']) }} units
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </section>

    <!-- Today's Report & This Month's Report -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Today's Report -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-200 flex items-center justify-between gap-2">
                <h2 class="font-semibold text-slate-900">
                    Today's Report
                </h2>

                @if ($todayCostSummary['has_unknown_cost'])
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                        Incomplete
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                        Complete
                    </span>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <tbody class="divide-y divide-slate-200">
                        <tr class="hover:bg-slate-50">
                            <th class="py-3.5 px-5 font-medium text-slate-600">Today's Sales Revenue</th>
                            <td class="py-3.5 px-5 font-semibold text-slate-900 text-right">
                                {{ number_format($todaySales, 2) }}
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50">
                            <th class="py-3.5 px-5 font-medium text-slate-600">Today's Purchases</th>
                            <td class="py-3.5 px-5 font-semibold text-slate-900 text-right">
                                {{ number_format($todayPurchases, 2) }}
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50">
                            <th class="py-3.5 px-5 font-medium text-slate-600">Today's Known COGS</th>
                            <td class="py-3.5 px-5 font-semibold text-slate-900 text-right">
                                {{ number_format($todayCostSummary['known_cogs'], 2) }}
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50">
                            <th class="py-3.5 px-5 font-medium text-slate-600">Today's Gross Profit</th>
                            <td class="py-3.5 px-5 font-semibold text-emerald-600 text-right">
                                {{ number_format($todayCostSummary['known_cost_gross_profit'], 2) }}
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50">
                            <th class="py-3.5 px-5 font-medium text-slate-600">Today's Expenses</th>
                            <td class="py-3.5 px-5 font-semibold text-rose-600 text-right">
                                {{ number_format($todayExpenses, 2) }}
                            </td>
                        </tr>

                        <tr class="bg-slate-50">
                            <th class="py-3.5 px-5 font-bold text-slate-900">Today's Net Profit</th>
                            <td class="py-3.5 px-5 font-bold text-right {{ $todayCostSummary['has_unknown_cost'] ? 'text-amber-600' : 'text-indigo-600' }}">
                                @if ($todayCostSummary['has_unknown_cost'])
                                    Not Final
                                @else
                                    {{ number_format($todayCostSummary['net_profit'], 2) }}
                                @endif
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50">
                            <th class="py-3.5 px-5 font-medium text-slate-600">Unknown Cost Quantity</th>
                            <td class="py-3.5 px-5 font-medium text-slate-700 text-right">
                                {{ number_format($todayCostSummary['unknown_cost_quantity']) }} units
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

        <!-- This Month's Report -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-200 flex items-center justify-between gap-2">
                <h2 class="font-semibold text-slate-900">
                    This Month's Report
                </h2>

                @if ($monthCostSummary['has_unknown_cost'])
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                        Incomplete
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                        Complete
                    </span>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <tbody class="divide-y divide-slate-200">
                        <tr class="hover:bg-slate-50">
                            <th class="py-3.5 px-5 font-medium text-slate-600">Monthly Sales Revenue</th>
                            <td class="py-3.5 px-5 font-semibold text-slate-900 text-right">
                                {{ number_format($monthSales, 2) }}
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50">
                            <th class="py-3.5 px-5 font-medium text-slate-600">Monthly Purchases</th>
                            <td class="py-3.5 px-5 font-semibold text-slate-900 text-right">
                                {{ number_format($monthPurchases, 2) }}
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50">
                            <th class="py-3.5 px-5 font-medium text-slate-600">Monthly Known COGS</th>
                            <td class="py-3.5 px-5 font-semibold text-slate-900 text-right">
                                {{ number_format($monthCostSummary['known_cogs'], 2) }}
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50">
                            <th class="py-3.5 px-5 font-medium text-slate-600">Monthly Gross Profit</th>
                            <td class="py-3.5 px-5 font-semibold text-emerald-600 text-right">
                                {{ number_format($monthCostSummary['known_cost_gross_profit'], 2) }}
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50">
                            <th class="py-3.5 px-5 font-medium text-slate-600">Monthly Expenses</th>
                            <td class="py-3.5 px-5 font-semibold text-rose-600 text-right">
                                {{ number_format($monthExpenses, 2) }}
                            </td>
                        </tr>

                        <tr class="bg-slate-50">
                            <th class="py-3.5 px-5 font-bold text-slate-900">Monthly Net Profit</th>
                            <td class="py-3.5 px-5 font-bold text-right {{ $monthCostSummary['has_unknown_cost'] ? 'text-amber-600' : 'text-indigo-600' }}">
                                @if ($monthCostSummary['has_unknown_cost'])
                                    Not Final
                                @else
                                    {{ number_format($monthCostSummary['net_profit'], 2) }}
                                @endif
                            </td>
                        </tr>

                        <tr class="hover:bg-slate-50">
                            <th class="py-3.5 px-5 font-medium text-slate-600">Unknown Cost Quantity</th>
                            <td class="py-3.5 px-5 font-medium text-slate-700 text-right">
                                {{ number_format($monthCostSummary['unknown_cost_quantity']) }} units
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

    </div>

@endsection