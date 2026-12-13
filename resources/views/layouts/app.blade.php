
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Clothing Shop POS')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside id="sidebar"
           class="hidden lg:flex w-64 bg-slate-900 text-slate-300 flex-col shrink-0">

        <div class="h-16 flex items-center px-6 border-b border-slate-800">

            <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white mr-3">
                <i data-lucide="shirt"></i>
            </div>

            <span class="font-bold text-white text-lg">
                Clothing POS
            </span>

        </div>

        <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">

            <p class="px-3 text-xs font-semibold uppercase text-slate-500 mb-2">
                Main Menu
            </p>

            @php
                $menuItems = [
                    [
                        'label' => 'Dashboard',
                        'url' => 'dashboard',
                        'icon' => 'layout-dashboard',
                        'route' => 'dashboard',
                    ],
                    [
                        'label' => 'Categories',
                        'url' => 'categories.index',
                        'icon' => 'folder',
                        'route' => 'categories.*',
                    ],
                    [
                        'label' => 'Products',
                        'url' => 'products.index',
                        'icon' => 'package',
                        'route' => 'products.*',
                    ],
                    [
                        'label' => 'Customers',
                        'url' => 'customers.index',
                        'icon' => 'users',
                        'route' => 'customers.*',
                    ],
                    [
                        'label' => 'Suppliers',
                        'url' => 'suppliers.index',
                        'icon' => 'factory',
                        'route' => 'suppliers.*',
                    ],
                ];

                $businessItems = [
                    [
                        'label' => 'Purchases',
                        'url' => 'purchases.index',
                        'icon' => 'shopping-bag',
                        'route' => 'purchases.*',
                    ],
                    [
                        'label' => 'Sales',
                        'url' => 'sales.index',
                        'icon' => 'shopping-cart',
                        'route' => 'sales.*',
                    ],
                    [
                        'label' => 'Customer Payments',
                        'url' => 'customer-payments.index',
                        'icon' => 'wallet',
                        'route' => 'customer-payments.*',
                    ],
                    [
                        'label' => 'Expenses',
                        'url' => 'expenses.index',
                        'icon' => 'receipt',
                        'route' => 'expenses.*',
                    ],
                    [
                        'label' => 'Reports',
                        'url' => 'reports.index',
                        'icon' => 'bar-chart-3',
                        'route' => 'reports.*',
                    ],
                ];

                $adminItems = [
                    [
                        'label' => 'User Management',
                        'url' => 'users.index',
                        'icon' => 'user-cog',
                        'route' => 'users.*',
                    ],
                    [
                        'label' => 'Role Management',
                        'url' => 'roles.index',
                        'icon' => 'shield-check',
                        'route' => 'roles.*',
                    ],
                    [
                        'label' => 'Permission Management',
                        'url' => 'permissions.index',
                        'icon' => 'key-round',
                        'route' => 'permissions.*',
                    ],
                ];
            @endphp

            @foreach($menuItems as $item)
                @if(\Illuminate\Support\Facades\Route::has($item['url']))
                    <a href="{{ route($item['url']) }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition
                       {{ request()->routeIs($item['route']) ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }}">

                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>

                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach

            <p class="px-3 text-xs font-semibold uppercase text-slate-500 mt-6 mb-2">
                Business
            </p>

            @foreach($businessItems as $item)
                @if(\Illuminate\Support\Facades\Route::has($item['url']))
                    <a href="{{ route($item['url']) }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition
                       {{ request()->routeIs($item['route']) ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }}">

                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>

                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach

            <p class="px-3 text-xs font-semibold uppercase text-slate-500 mt-6 mb-2">
                Administration
            </p>

            @foreach($adminItems as $item)
                @if(\Illuminate\Support\Facades\Route::has($item['url']))
                    <a href="{{ route($item['url']) }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition
                       {{ request()->routeIs($item['route']) ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }}">

                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>

                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach

        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 min-w-0 flex flex-col">

        <!-- Header -->
        <header class="h-16 bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between shrink-0">

            <div class="flex items-center gap-3">

                <button type="button"
                        onclick="toggleSidebar()"
                        class="lg:hidden p-2 rounded-lg hover:bg-slate-100"
                        aria-label="Toggle navigation">

                    <i data-lucide="menu"></i>

                </button>

                <span class="text-sm font-medium text-slate-500">
                    Clothing Shop POS
                </span>

            </div>

            <div class="flex items-center gap-3">

                <span class="text-sm text-slate-600">
                    {{ session('python_user.name', 'User') }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="bg-rose-50 hover:bg-rose-100 text-rose-600 text-sm font-semibold px-3 py-2 rounded-xl">

                        Logout

                    </button>
                </form>

            </div>

        </header>

        <!-- Page Content -->
        <main class="flex-1 p-4 lg:p-8 max-w-7xl w-full mx-auto space-y-6">

            @yield('content')

        </main>

        <!-- Footer -->
        <footer class="py-6 text-center text-xs text-slate-400">

            Clothing Shop POS

        </footer>

    </div>

</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');

        sidebar.classList.toggle('hidden');
        sidebar.classList.toggle('flex');

        sidebar.classList.toggle('fixed');
        sidebar.classList.toggle('inset-y-0');
        sidebar.classList.toggle('left-0');
        sidebar.classList.toggle('z-50');
    }

    lucide.createIcons();
</script>

@stack('scripts')

</body>
</html>
