<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Reports - Clothing POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'] } } }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">

<div class="flex min-h-screen">
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 z-20 bg-slate-900/50 backdrop-blur-sm hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-slate-300 flex flex-col transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200 shrink-0">
        <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/30">
                    <i data-lucide="shirt" class="w-5 h-5"></i>
                </div>
                <span class="font-bold text-white text-lg tracking-tight">Clothing POS</span>
            </div>
            <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-1">
            <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-2">Main Menu</p>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="folder" class="w-4 h-4"></i>
                <span>Categories</span>
            </a>
            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="package" class="w-4 h-4"></i>
                <span>Products</span>
            </a>
            <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="users" class="w-4 h-4"></i>
                <span>Customers</span>
            </a>
            <a href="{{ route('suppliers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="factory" class="w-4 h-4"></i>
                <span>Suppliers</span>
            </a>

            <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500 mt-6 mb-2">Transactions</p>
            <a href="{{ route('purchases.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                <span>Purchases</span>
            </a>
            <a href="{{ route('sales.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="banknote" class="w-4 h-4"></i>
                <span>Sales</span>
            </a>
            <a href="{{ route('customer-payments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="credit-card" class="w-4 h-4"></i>
                <span>Customer Payments</span>
            </a>
            <a href="{{ route('expenses.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="receipt" class="w-4 h-4"></i>
                <span>Expenses</span>
            </a>

            <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500 mt-6 mb-2">Business</p>
            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium bg-indigo-600 text-white shadow-sm shadow-indigo-500/20">
                <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                <span>Reports</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <span class="text-sm font-medium text-slate-500">Clothing Shop POS</span>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-8 max-w-6xl w-full mx-auto space-y-6">
            <!-- Header & Export Button -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-2">
                        <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
                        <span>/</span>
                        <span class="text-slate-900">Business Reports</span>
                    </nav>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Business Reports</h1>
                    <p class="text-sm text-slate-500 mt-1">Financial overview, profit & loss, and daily/monthly performance</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('reports.export') }}" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm shadow-emerald-500/20 transition-all">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Download Excel Report</span>
                    </a>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition-all">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Back to Dashboard</span>
                    </a>
                </div>
            </div>

            <!-- Overall Business Summary KPI Cards -->
            <div>
                <h2 class="text-base font-semibold text-slate-900 mb-3">Overall Business Summary</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 lg:gap-6">
                    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-500">Total Sales</span>
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                <i data-lucide="trending-up" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <p class="text-2xl font-bold text-slate-900 mt-3">{{ number_format($totalSales, 2) }}</p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-500">Total Purchases</span>
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <p class="text-2xl font-bold text-slate-900 mt-3">{{ number_format($totalPurchases, 2) }}</p>
                    </div>

                    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-500">Total Expenses</span>
                            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                                <i data-lucide="wallet" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <p class="text-2xl font-bold text-rose-600 mt-3">{{ number_format($totalExpenses, 2) }}</p>
                    </div>
                </div>
            </div>

            <!-- Overall Profit & Loss Summary -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-slate-900">Overall Profit & Loss Summary</h2>
                    @if ($overallCostSummary['has_unknown_cost'])
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Incomplete - Some inventory costs are unknown
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Complete - All sold inventory costs are known
                        </span>
                    @endif
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <tbody class="divide-y divide-slate-200">
                            <tr class="hover:bg-slate-50/80">
                                <th class="py-3.5 px-6 font-semibold text-slate-600 w-1/2">Known Cost of Goods Sold (COGS)</th>
                                <td class="py-3.5 px-6 font-semibold text-slate-900 text-right">{{ number_format($overallCostSummary['known_cogs'], 2) }}</td>
                            </tr>
                            <tr class="hover:bg-slate-50/80">
                                <th class="py-3.5 px-6 font-semibold text-slate-600">Known Cost Sales Revenue</th>
                                <td class="py-3.5 px-6 font-semibold text-slate-900 text-right">{{ number_format($overallCostSummary['known_cost_sales_revenue'], 2) }}</td>
                            </tr>
                            <tr class="hover:bg-slate-50/80">
                                <th class="py-3.5 px-6 font-semibold text-slate-600">Gross Profit (Known Cost Only)</th>
                                <td class="py-3.5 px-6 font-semibold text-emerald-600 text-right">{{ number_format($overallCostSummary['known_cost_gross_profit'], 2) }}</td>
                            </tr>
                            <tr class="hover:bg-slate-50/80">
                                <th class="py-3.5 px-6 font-semibold text-slate-600">Total Expenses</th>
                                <td class="py-3.5 px-6 font-semibold text-rose-600 text-right">{{ number_format($totalExpenses, 2) }}</td>
                            </tr>
                            <tr class="bg-slate-50/80">
                                <th class="py-4 px-6 font-bold text-slate-900">Net Profit (Known Cost Only)</th>
                                <td class="py-4 px-6 font-bold text-right {{ $overallCostSummary['has_unknown_cost'] ? 'text-amber-600' : 'text-indigo-600' }}">
                                    @if ($overallCostSummary['has_unknown_cost'])
                                        Not Final
                                    @else
                                        {{ number_format($overallCostSummary['net_profit'], 2) }}
                                    @endif
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/80">
                                <th class="py-3.5 px-6 font-semibold text-slate-600">Unknown Cost Quantity</th>
                                <td class="py-3.5 px-6 font-medium text-slate-700 text-right">{{ number_format($overallCostSummary['unknown_cost_quantity']) }} units</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Today's Report & This Month's Report -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Today's Report -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-slate-200 flex items-center justify-between gap-2">
                        <h2 class="text-base font-semibold text-slate-900">Today's Report</h2>
                        @if ($todayCostSummary['has_unknown_cost'])
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Incomplete</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Complete</span>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <tbody class="divide-y divide-slate-200">
                                <tr class="hover:bg-slate-50/80">
                                    <th class="py-3 px-5 font-medium text-slate-600">Today's Sales Revenue</th>
                                    <td class="py-3 px-5 font-semibold text-slate-900 text-right">{{ number_format($todaySales, 2) }}</td>
                                </tr>
                                <tr class="hover:bg-slate-50/80">
                                    <th class="py-3 px-5 font-medium text-slate-600">Today's Purchases</th>
                                    <td class="py-3 px-5 font-semibold text-slate-900 text-right">{{ number_format($todayPurchases, 2) }}</td>
                                </tr>
                                <tr class="hover:bg-slate-50/80">
                                    <th class="py-3 px-5 font-medium text-slate-600">Today's Known COGS</th>
                                    <td class="py-3 px-5 font-semibold text-slate-900 text-right">{{ number_format($todayCostSummary['known_cogs'], 2) }}</td>
                                </tr>
                                <tr class="hover:bg-slate-50/80">
                                    <th class="py-3 px-5 font-medium text-slate-600">Today's Gross Profit</th>
                                    <td class="py-3 px-5 font-semibold text-emerald-600 text-right">{{ number_format($todayCostSummary['known_cost_gross_profit'], 2) }}</td>
                                </tr>
                                <tr class="hover:bg-slate-50/80">
                                    <th class="py-3 px-5 font-medium text-slate-600">Today's Expenses</th>
                                    <td class="py-3 px-5 font-semibold text-rose-600 text-right">{{ number_format($todayExpenses, 2) }}</td>
                                </tr>
                                <tr class="bg-slate-50/80">
                                    <th class="py-3.5 px-5 font-bold text-slate-900">Today's Net Profit</th>
                                    <td class="py-3.5 px-5 font-bold text-right {{ $todayCostSummary['has_unknown_cost'] ? 'text-amber-600' : 'text-indigo-600' }}">
                                        @if ($todayCostSummary['has_unknown_cost'])
                                            Not Final
                                        @else
                                            {{ number_format($todayCostSummary['net_profit'], 2) }}
                                        @endif
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50/80">
                                    <th class="py-3 px-5 font-medium text-slate-600">Unknown Cost Quantity</th>
                                    <td class="py-3 px-5 font-medium text-slate-700 text-right">{{ number_format($todayCostSummary['unknown_cost_quantity']) }} units</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- This Month's Report -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-slate-200 flex items-center justify-between gap-2">
                        <h2 class="text-base font-semibold text-slate-900">This Month's Report</h2>
                        @if ($monthCostSummary['has_unknown_cost'])
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Incomplete</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Complete</span>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <tbody class="divide-y divide-slate-200">
                                <tr class="hover:bg-slate-50/80">
                                    <th class="py-3 px-5 font-medium text-slate-600">Monthly Sales Revenue</th>
                                    <td class="py-3 px-5 font-semibold text-slate-900 text-right">{{ number_format($monthSales, 2) }}</td>
                                </tr>
                                <tr class="hover:bg-slate-50/80">
                                    <th class="py-3 px-5 font-medium text-slate-600">Monthly Purchases</th>
                                    <td class="py-3 px-5 font-semibold text-slate-900 text-right">{{ number_format($monthPurchases, 2) }}</td>
                                </tr>
                                <tr class="hover:bg-slate-50/80">
                                    <th class="py-3 px-5 font-medium text-slate-600">Monthly Known COGS</th>
                                    <td class="py-3 px-5 font-semibold text-slate-900 text-right">{{ number_format($monthCostSummary['known_cogs'], 2) }}</td>
                                </tr>
                                <tr class="hover:bg-slate-50/80">
                                    <th class="py-3 px-5 font-medium text-slate-600">Monthly Gross Profit</th>
                                    <td class="py-3 px-5 font-semibold text-emerald-600 text-right">{{ number_format($monthCostSummary['known_cost_gross_profit'], 2) }}</td>
                                </tr>
                                <tr class="hover:bg-slate-50/80">
                                    <th class="py-3 px-5 font-medium text-slate-600">Monthly Expenses</th>
                                    <td class="py-3 px-5 font-semibold text-rose-600 text-right">{{ number_format($monthExpenses, 2) }}</td>
                                </tr>
                                <tr class="bg-slate-50/80">
                                    <th class="py-3.5 px-5 font-bold text-slate-900">Monthly Net Profit</th>
                                    <td class="py-3.5 px-5 font-bold text-right {{ $monthCostSummary['has_unknown_cost'] ? 'text-amber-600' : 'text-indigo-600' }}">
                                        @if ($monthCostSummary['has_unknown_cost'])
                                            Not Final
                                        @else
                                            {{ number_format($monthCostSummary['net_profit'], 2) }}
                                        @endif
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50/80">
                                    <th class="py-3 px-5 font-medium text-slate-600">Unknown Cost Quantity</th>
                                    <td class="py-3 px-5 font-medium text-slate-700 text-right">{{ number_format($monthCostSummary['unknown_cost_quantity']) }} units</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>

        <footer class="py-6 text-center text-xs text-slate-400">
            Clothing Shop POS | Business Reports
        </footer>
    </div>
</div>

<script>
    lucide.createIcons();
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('sidebar-backdrop').classList.toggle('hidden');
    }
</script>
</body>
</html>
