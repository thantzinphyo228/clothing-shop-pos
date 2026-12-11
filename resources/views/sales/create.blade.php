<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Sale - Clothing POS</title>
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
        <header class="h-16 bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <span class="text-sm font-medium text-slate-500">Clothing Shop POS</span>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-8 max-w-5xl w-full mx-auto space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-2">
                        <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
                        <span>/</span>
                        <a href="{{ route('sales.index') }}" class="hover:text-indigo-600">Sales</a>
                        <span>/</span>
                        <span class="text-slate-900">New Sale</span>
                    </nav>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Create New Sale</h1>
                    <p class="text-sm text-slate-500 mt-1">Record a new customer sale and deduct stock</p>
                </div>
                <a href="{{ route('sales.index') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition-all">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Back to Sales</span>
                </a>
            </div>

            @if($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                    <strong class="font-semibold block mb-1">Please fix the following errors:</strong>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Inline Warning Banner (Replaces alert()) -->
            <div id="item-warning" class="hidden items-center gap-3 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600 shrink-0"></i>
                <span>At least one product is required for a sale.</span>
            </div>

            <form action="{{ route('sales.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Sale Information Card -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <h2 class="text-base font-semibold text-slate-900 mb-4">Sale Information</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="customer_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Customer</label>
                            <select id="customer_id" name="customer_id"
                                class="w-full px-4 py-2.5 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                <option value="">Walk-in Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="sale_date" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Sale Date <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" id="sale_date" name="sale_date" value="{{ old('sale_date', date('Y-m-d')) }}" required
                                class="w-full px-4 py-2.5 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                    </div>
                </div>

                <!-- Products Card -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                        <h2 class="text-base font-semibold text-slate-900">Products</h2>
                        <button type="button" id="addProduct" class="inline-flex items-center gap-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold px-3.5 py-2 rounded-xl transition-colors">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>Add Product</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    <th class="py-3 px-4 min-w-[220px]">Product</th>
                                    <th class="py-3 px-4 w-28">Quantity</th>
                                    <th class="py-3 px-4 w-36">Unit Price</th>
                                    <th class="py-3 px-4 w-32">Discount</th>
                                    <th class="py-3 px-4 w-20 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody id="productRows" class="divide-y divide-slate-200 text-sm">
                                <tr>
                                    <td class="py-3 px-4">
                                        <select name="items[0][product_id]" required
                                            class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500">
                                            <option value="">Select Product</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}">
                                                    {{ $product->name }} (Stock: {{ $product->stock_quantity }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="py-3 px-4">
                                        <input type="number" name="items[0][quantity]" min="1" value="1" required
                                            class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500">
                                    </td>
                                    <td class="py-3 px-4">
                                        <input type="number" name="items[0][unit_price]" min="0" step="0.01" value="0" required
                                            class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500">
                                    </td>
                                    <td class="py-3 px-4">
                                        <input type="number" name="items[0][discount]" min="0" step="0.01" value="0"
                                            class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500">
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <button type="button" onclick="removeRow(this)" class="p-2 rounded-lg text-rose-600 bg-rose-50 hover:bg-rose-100 transition-colors" title="Remove">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Payment Information Card -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                    <h2 class="text-base font-semibold text-slate-900">Payment Information</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label for="discount" class="block text-sm font-semibold text-slate-700 mb-1.5">Overall Discount</label>
                            <input type="number" id="discount" name="discount" min="0" step="0.01" value="{{ old('discount', 0) }}"
                                class="w-full px-4 py-2.5 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>

                        <div>
                            <label for="tax" class="block text-sm font-semibold text-slate-700 mb-1.5">Tax</label>
                            <input type="number" id="tax" name="tax" min="0" step="0.01" value="{{ old('tax', 0) }}"
                                class="w-full px-4 py-2.5 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>

                        <div>
                            <label for="paid_amount" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Paid Amount <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" id="paid_amount" name="paid_amount" min="0" step="0.01" value="{{ old('paid_amount', 0) }}" required
                                class="w-full px-4 py-2.5 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-semibold text-slate-700 mb-1.5">Notes</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Optional sale notes..."
                            class="w-full px-4 py-2.5 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all resize-y">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-slate-200">
                        <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition-all">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span>Save Sale</span>
                        </button>
                        <a href="{{ route('sales.index') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition-all">
                            <span>Cancel</span>
                        </a>
                    </div>
                </div>
            </form>
        </main>

        <footer class="py-6 text-center text-xs text-slate-400">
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

    let itemIndex = 1;

    document.getElementById('addProduct').addEventListener('click', function () {
        const tbody = document.getElementById('productRows');
        const row = document.createElement('tr');

        row.innerHTML = `
            <td class="py-3 px-4">
                <select name="items[${itemIndex}][product_id]" required
                    class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500">
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }} (Stock: {{ $product->stock_quantity }})
                        </option>
                    @endforeach
                </select>
            </td>
            <td class="py-3 px-4">
                <input type="number" name="items[${itemIndex}][quantity]" min="1" value="1" required
                    class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500">
            </td>
            <td class="py-3 px-4">
                <input type="number" name="items[${itemIndex}][unit_price]" min="0" step="0.01" value="0" required
                    class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500">
            </td>
            <td class="py-3 px-4">
                <input type="number" name="items[${itemIndex}][discount]" min="0" step="0.01" value="0"
                    class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-xl outline-none focus:border-indigo-500">
            </td>
            <td class="py-3 px-4 text-right">
                <button type="button" onclick="removeRow(this)" class="p-2 rounded-lg text-rose-600 bg-rose-50 hover:bg-rose-100 transition-colors" title="Remove">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
            </td>
        `;

        tbody.appendChild(row);
        itemIndex++;
        lucide.createIcons();
    });

    function removeRow(button) {
        const tbody = document.getElementById('productRows');
        const warning = document.getElementById('item-warning');

        if (tbody.rows.length > 1) {
            button.closest('tr').remove();
            warning.classList.add('hidden');
            warning.classList.remove('flex');
        } else {
            warning.classList.remove('hidden');
            warning.classList.add('flex');
            setTimeout(() => {
                warning.classList.add('hidden');
                warning.classList.remove('flex');
            }, 3000);
        }
    }
</script>
</body>
</html>