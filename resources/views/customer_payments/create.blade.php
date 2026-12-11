<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Customer Payment - Clothing POS</title>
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
            <a href="{{ route('customer-payments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium bg-indigo-600 text-white shadow-sm shadow-indigo-500/20">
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
        <header class="h-16 bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <span class="text-sm font-medium text-slate-500">Clothing Shop POS</span>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-8 max-w-4xl w-full mx-auto space-y-6">
            <div>
                <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('customer-payments.index') }}" class="hover:text-indigo-600">Customer Payments</a>
                    <span>/</span>
                    <span class="text-slate-900">Record Payment</span>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Record Customer Payment</h1>
                <p class="text-sm text-slate-500 mt-1">Log a payment received from a customer</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <h2 class="text-lg font-semibold text-slate-900">Payment Details</h2>
                <p class="text-sm text-slate-500 mt-1 mb-6">Select the customer and enter the payment amount.</p>

                @if ($errors->any())
                    <div class="p-4 mb-6 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                        <strong class="font-semibold block mb-1">Please fix the following errors:</strong>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('customer-payments.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="customer_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Customer <span class="text-rose-500">*</span>
                        </label>
                        <select id="customer_id" name="customer_id" required
                            class="w-full px-4 py-2.5 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                            <option value="">Select Customer</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} - Outstanding: {{ number_format($customer->total_due, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="payment_date" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Payment Date <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="date"
                                id="payment_date"
                                name="payment_date"
                                value="{{ old('payment_date', date('Y-m-d')) }}"
                                required
                                class="w-full px-4 py-2.5 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all"
                            >
                        </div>

                        <div>
                            <label for="amount" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Payment Amount <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="number"
                                id="amount"
                                name="amount"
                                step="0.01"
                                min="0.01"
                                value="{{ old('amount') }}"
                                placeholder="0.00"
                                required
                                class="w-full px-4 py-2.5 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="payment_method" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Payment Method <span class="text-rose-500">*</span>
                        </label>
                        <select id="payment_method" name="payment_method" required
                            class="w-full px-4 py-2.5 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="kpay" {{ old('payment_method') == 'kpay' ? 'selected' : '' }}>KPay</option>
                            <option value="wavepay" {{ old('payment_method') == 'wavepay' ? 'selected' : '' }}>WavePay</option>
                            <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                        </select>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-semibold text-slate-700 mb-1.5">Notes</label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="3"
                            placeholder="Optional payment reference or notes..."
                            class="w-full px-4 py-2.5 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all resize-y"
                        >{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-slate-200">
                        <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition-all">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span>Save Payment</span>
                        </button>
                        <a href="{{ route('customer-payments.index') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition-all">
                            <i data-lucide="arrow-left" class="w-4 h-4"></i>
                            <span>Back to Payments</span>
                        </a>
                    </div>
                </form>
            </div>
        </main>

        <footer class="py-6 text-center text-xs text-slate-400">
            Clothing Shop POS | Customer Payments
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