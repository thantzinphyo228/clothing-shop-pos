<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Details - Clothing POS</title>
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
            <a href="{{ route('suppliers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium bg-indigo-600 text-white shadow-sm shadow-indigo-500/20">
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
                    <a href="{{ route('suppliers.index') }}" class="hover:text-indigo-600">Suppliers</a>
                    <span>/</span>
                    <span class="text-slate-900">Details</span>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Supplier Details</h1>
                <p class="text-sm text-slate-500 mt-1">View full supplier profile and contact details</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                    <h2 class="text-lg font-semibold text-slate-900">Supplier Information</h2>
                    @if($supplier->is_active)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Inactive
                        </span>
                    @endif
                </div>

                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <dt class="font-semibold text-slate-500">Supplier ID</dt>
                        <dd class="sm:col-span-2 text-slate-900 font-medium">#{{ $supplier->id }}</dd>
                    </div>
                    <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <dt class="font-semibold text-slate-500">Supplier Name</dt>
                        <dd class="sm:col-span-2 text-slate-900 font-semibold">{{ $supplier->name }}</dd>
                    </div>
                    <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <dt class="font-semibold text-slate-500">Company Name</dt>
                        <dd class="sm:col-span-2 text-slate-700">{{ $supplier->company_name ?? '-' }}</dd>
                    </div>
                    <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <dt class="font-semibold text-slate-500">Contact Person</dt>
                        <dd class="sm:col-span-2 text-slate-700">{{ $supplier->contact_person ?? '-' }}</dd>
                    </div>
                    <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <dt class="font-semibold text-slate-500">Phone</dt>
                        <dd class="sm:col-span-2 text-slate-700">{{ $supplier->phone ?? '-' }}</dd>
                    </div>
                    <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <dt class="font-semibold text-slate-500">Email</dt>
                        <dd class="sm:col-span-2 text-slate-700">{{ $supplier->email ?? '-' }}</dd>
                    </div>
                    <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <dt class="font-semibold text-slate-500">Address</dt>
                        <dd class="sm:col-span-2 text-slate-700">{{ $supplier->address ?? '-' }}</dd>
                    </div>
                    <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <dt class="font-semibold text-slate-500">Notes</dt>
                        <dd class="sm:col-span-2 text-slate-700">{{ $supplier->notes ?? '-' }}</dd>
                    </div>
                    <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <dt class="font-semibold text-slate-500">Created At</dt>
                        <dd class="sm:col-span-2 text-slate-600">{{ $supplier->created_at?->format('Y-m-d H:i') ?? '-' }}</dd>
                    </div>
                </dl>

                <div class="flex flex-wrap items-center gap-3 pt-6 border-t border-slate-200">
                    <a href="{{ route('suppliers.edit', $supplier) }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition-all">
                        <i data-lucide="pencil" class="w-4 h-4"></i>
                        <span>Edit Supplier</span>
                    </a>
                    <a href="{{ route('suppliers.index') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition-all">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Back to List</span>
                    </a>
                </div>
            </div>
        </main>

        <footer class="py-6 text-center text-xs text-slate-400">
            Clothing Shop POS | Supplier Management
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