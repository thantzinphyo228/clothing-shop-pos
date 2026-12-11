<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sale Details - {{ $sale->sale_number }}</title>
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
    <style>
        @media print {
            @page { margin: 5mm; }
            body { background: white !important; }
            .no-print { display: none !important; }
            .print-full { max-width: none !important; width: 100% !important; padding: 0 !important; margin: 0 !important; }
            .print-card { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">

<div class="flex min-h-screen">
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 z-20 bg-slate-900/50 backdrop-blur-sm hidden lg:hidden no-print"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="no-print fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-slate-300 flex flex-col transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200 shrink-0">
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
            <a href="{{ route('sales.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium bg-indigo-600 text-white shadow-sm shadow-indigo-500/20">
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
            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-800 hover:text-white transition-colors">
                <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                <span>Reports</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="no-print h-16 bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <span class="text-sm font-medium text-slate-500">Clothing Shop POS</span>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-8 max-w-5xl w-full mx-auto space-y-6 print-full">
            <div class="no-print flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-2">
                        <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
                        <span>/</span>
                        <a href="{{ route('sales.index') }}" class="hover:text-indigo-600">Sales</a>
                        <span>/</span>
                        <span class="text-slate-900">Details</span>
                    </nav>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Sale Details</h1>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <button onclick="window.print()" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm shadow-emerald-500/20 transition-all">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Print Receipt</span>
                    </button>
                    <a href="{{ route('sales.index') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition-all">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Back to Sales</span>
                    </a>
                </div>
            </div>

            <!-- Sale Info Card -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 print-card">
                <div class="flex items-center justify-between pb-4 border-b border-slate-200 mb-5">
                    <h2 class="text-base font-semibold text-slate-900">Sale Information</h2>
                    @php
                        $status = strtolower($sale->status);
                        $statusClass = match($status) {
                            'paid', 'completed' => 'bg-emerald-50 text-emerald-700',
                            'partial' => 'bg-amber-50 text-amber-700',
                            default => 'bg-rose-50 text-rose-700',
                        };
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                        {{ ucfirst($sale->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Sale Number</span>
                        <span class="font-mono font-semibold text-indigo-600">{{ $sale->sale_number }}</span>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Customer</span>
                        <span class="font-semibold text-slate-900">{{ $sale->customer->name ?? 'Walk-in Customer' }}</span>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Sale Date</span>
                        <span class="font-semibold text-slate-900">{{ $sale->sale_date }}</span>
                    </div>
                </div>
            </div>

            <!-- Sale Items Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden print-card">
                <div class="p-5 border-b border-slate-200">
                    <h2 class="text-base font-semibold text-slate-900">Sale Items</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-6">Product</th>
                                <th class="py-3.5 px-6">Quantity</th>
                                <th class="py-3.5 px-6">Unit Price</th>
                                <th class="py-3.5 px-6">Discount</th>
                                <th class="py-3.5 px-6 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-sm">
                            @foreach ($sale->items as $item)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-6 font-semibold text-slate-900">{{ $item->product->name ?? 'Deleted Product' }}</td>
                                    <td class="py-4 px-6 text-slate-600">{{ $item->quantity }}</td>
                                    <td class="py-4 px-6 text-slate-600">{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="py-4 px-6 text-slate-600">{{ number_format($item->discount, 2) }}</td>
                                    <td class="py-4 px-6 font-semibold text-slate-900 text-right">{{ number_format($item->total_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Payment Summary & Notes -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @if ($sale->notes)
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 print-card">
                        <h2 class="text-base font-semibold text-slate-900 mb-3">Notes</h2>
                        <p class="text-sm text-slate-600">{{ $sale->notes }}</p>
                    </div>
                @endif

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 print-card {{ !$sale->notes ? 'md:col-span-2' : '' }}">
                    <h2 class="text-base font-semibold text-slate-900 mb-4">Payment Summary</h2>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <dt>Subtotal</dt>
                            <dd class="font-medium text-slate-900">{{ number_format($sale->subtotal, 2) }}</dd>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <dt>Discount</dt>
                            <dd class="font-medium text-slate-900">{{ number_format($sale->discount, 2) }}</dd>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <dt>Tax</dt>
                            <dd class="font-medium text-slate-900">{{ number_format($sale->tax, 2) }}</dd>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-slate-200 text-base font-bold text-slate-900">
                            <dt>Total Amount</dt>
                            <dd>{{ number_format($sale->total_amount, 2) }}</dd>
                        </div>
                        <div class="flex justify-between text-emerald-600 font-semibold">
                            <dt>Paid Amount</dt>
                            <dd>{{ number_format($sale->paid_amount, 2) }}</dd>
                        </div>
                        <div class="flex justify-between {{ $sale->due_amount > 0 ? 'text-rose-600' : 'text-slate-600' }} font-semibold">
                            <dt>Due Amount</dt>
                            <dd>{{ number_format($sale->due_amount, 2) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </main>

        <footer class="no-print py-6 text-center text-xs text-slate-400">
            Clothing Shop POS | Sales Management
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