<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Clothing Shop POS</title>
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
    <!-- Mobile Sidebar Backdrop -->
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
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium bg-indigo-600 text-white shadow-sm shadow-indigo-500/20">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ url('/categories') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="folder" class="w-4 h-4"></i>
                <span>Categories</span>
            </a>
            <a href="{{ url('/products') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="package" class="w-4 h-4"></i>
                <span>Products</span>
            </a>
            <a href="{{ url('/customers') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="users" class="w-4 h-4"></i>
                <span>Customers</span>
            </a>
            <a href="{{ url('/suppliers') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="factory" class="w-4 h-4"></i>
                <span>Suppliers</span>
            </a>

            <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500 mt-6 mb-2">Transactions</p>
            <a href="{{ url('/purchases') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                <span>Purchases</span>
            </a>
            <a href="{{ url('/sales') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="banknote" class="w-4 h-4"></i>
                <span>Sales</span>
            </a>
            <a href="{{ url('/customer-payments') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="credit-card" class="w-4 h-4"></i>
                <span>Customer Payments</span>
            </a>
            <a href="{{ url('/expenses') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="receipt" class="w-4 h-4"></i>
                <span>Expenses</span>
            </a>

            <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500 mt-6 mb-2">Business</p>
            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                <span>Reports</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header -->
        <header class="h-16 bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <span class="text-sm font-medium text-slate-500">Clothing Shop POS</span>
            </div>
            <div class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 bg-slate-100 px-3 py-1.5 rounded-full">
                <i data-lucide="calendar" class="w-3.5 h-3.5 text-indigo-600"></i>
                <span>{{ now()->format('d M Y') }}</span>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-8 max-w-7xl w-full mx-auto space-y-8">
            <!-- Page Heading -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard</h1>
                    <p class="text-sm text-slate-500 mt-1">Clothing shop business overview, daily performance & recent activity</p>
                </div>
                <div class="flex items-center gap-2.5">
                    <a href="{{ url('/sales') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm shadow-indigo-500/20 transition-all">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>New Sale</span>
                    </a>
                </div>
            </div>

            <!-- Business Overview -->
            <section class="space-y-4">
                <h2 class="text-base font-semibold text-slate-900">Business Overview</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    <!-- Total Products -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-medium text-slate-500">Total Products</span>
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                <i data-lucide="package" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-slate-900">{{ number_format($totalProducts) }}</div>
                    </div>

                    <!-- Total Customers -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-medium text-slate-500">Total Customers</span>
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                <i data-lucide="users" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-slate-900">{{ number_format($totalCustomers) }}</div>
                    </div>

                    <!-- Total Suppliers -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-medium text-slate-500">Total Suppliers</span>
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                                <i data-lucide="factory" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-slate-900">{{ number_format($totalSuppliers) }}</div>
                    </div>

                    <!-- Total Sales -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-medium text-slate-500">Total Sales</span>
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                <i data-lucide="banknote" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-slate-900 break-all">{{ number_format($totalSales, 2) }}</div>
                    </div>

                    <!-- Total Purchases -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-medium text-slate-500">Total Purchases</span>
                            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-slate-900 break-all">{{ number_format($totalPurchases, 2) }}</div>
                    </div>

                    <!-- Total Expenses -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-medium text-slate-500">Total Expenses</span>
                            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                <i data-lucide="receipt" class="w-5 h-5"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-slate-900 break-all">{{ number_format($totalExpenses, 2) }}</div>
                    </div>
                </div>
            </section>

            <!-- Today's Summary -->
            <section class="space-y-4">
                <h2 class="text-base font-semibold text-slate-900">Today's Summary</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Today's Sales</p>
                            <p class="text-2xl font-bold text-emerald-600 mt-1.5 break-all">{{ number_format($todaySales, 2) }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <i data-lucide="trending-up" class="w-6 h-6"></i>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Today's Expenses</p>
                            <p class="text-2xl font-bold text-rose-600 mt-1.5 break-all">{{ number_format($todayExpenses, 2) }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                            <i data-lucide="trending-down" class="w-6 h-6"></i>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Low Stock Products -->
            <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                        <h2 class="text-base font-semibold text-slate-900">Low Stock Products</h2>
                    </div>
                    <a href="{{ url('/products') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">View all</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-6">Product</th>
                                <th class="py-3.5 px-6">SKU</th>
                                <th class="py-3.5 px-6">Current Stock</th>
                                <th class="py-3.5 px-6">Minimum Stock</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-sm">
                            @forelse($lowStockProducts as $product)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-6 font-semibold text-slate-900">{{ $product->name }}</td>
                                    <td class="py-4 px-6 text-slate-500 font-mono text-xs">{{ $product->sku }}</td>
                                    <td class="py-4 px-6">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">
                                            {{ $product->stock_quantity }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-slate-600">{{ $product->min_stock_level }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-slate-400">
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
                        <h2 class="text-base font-semibold text-slate-900">Latest Sales</h2>
                        <a href="{{ url('/sales') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">View all</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    <th class="py-3.5 px-5">Sale #</th>
                                    <th class="py-3.5 px-5">Customer</th>
                                    <th class="py-3.5 px-5">Date</th>
                                    <th class="py-3.5 px-5 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 text-sm">
                                @forelse($latestSales as $sale)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-3.5 px-5 font-semibold text-slate-900 whitespace-nowrap">{{ $sale->sale_number }}</td>
                                        <td class="py-3.5 px-5 text-slate-600">{{ $sale->customer->name ?? 'Walk-in Customer' }}</td>
                                        <td class="py-3.5 px-5 text-slate-500 text-xs whitespace-nowrap">{{ $sale->sale_date }}</td>
                                        <td class="py-3.5 px-5 font-semibold text-emerald-700 text-right whitespace-nowrap">
                                            {{ number_format($sale->total_amount, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-slate-400">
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
                        <h2 class="text-base font-semibold text-slate-900">Latest Purchases</h2>
                        <a href="{{ url('/purchases') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">View all</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    <th class="py-3.5 px-5">Purchase #</th>
                                    <th class="py-3.5 px-5">Supplier</th>
                                    <th class="py-3.5 px-5">Date</th>
                                    <th class="py-3.5 px-5 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 text-sm">
                                @forelse($latestPurchases as $purchase)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="py-3.5 px-5 font-semibold text-slate-900 whitespace-nowrap">{{ $purchase->purchase_number }}</td>
                                        <td class="py-3.5 px-5 text-slate-600">{{ $purchase->supplier->name ?? 'N/A' }}</td>
                                        <td class="py-3.5 px-5 text-slate-500 text-xs whitespace-nowrap">{{ $purchase->purchase_date }}</td>
                                        <td class="py-3.5 px-5 font-semibold text-slate-900 text-right whitespace-nowrap">
                                            {{ number_format($purchase->total_amount, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-10 text-center text-slate-400">
                                            No purchases recorded.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>

        <footer class="py-6 text-center text-xs text-slate-400">
            Clothing Shop POS | Business Management System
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
