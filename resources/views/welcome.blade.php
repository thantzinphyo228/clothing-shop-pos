<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome - Clothing Shop POS</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Top Navigation -->
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-full flex items-center justify-between">

            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white">
                    <i data-lucide="shirt" class="w-5 h-5"></i>
                </div>
                <span class="font-bold text-slate-900 text-lg">
                    Clothing POS
                </span>
            </div>

            @if (Route::has('login'))
                <nav class="flex items-center gap-2.5">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm font-semibold text-slate-700 hover:text-indigo-600 px-3.5 py-2 rounded-xl transition">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif

        </div>
    </header>

    <!-- Main Hero Section -->
    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 py-12">
        <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

            <!-- Left Content -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold border border-indigo-100">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span>Retail &amp; Inventory Management System</span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-bold text-slate-900 tracking-tight leading-tight">
                    Manage your clothing shop <span class="text-indigo-600">smarter &amp; faster.</span>
                </h1>

                <p class="text-base text-slate-600 leading-relaxed max-w-2xl">
                    Track categories, products, low-stock alerts, daily sales, supplier purchases, customer payments, and expenses in one clean and organized workspace.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-6 py-3 rounded-xl transition">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            Go to Dashboard
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-6 py-3 rounded-xl transition">
                                <i data-lucide="log-in" class="w-4 h-4"></i>
                                Sign In to POS
                            </a>
                        @endif

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-sm font-semibold px-6 py-3 rounded-xl transition">
                                Create Account
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right Feature Card -->
            <div class="lg:col-span-5">
                <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                    <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                        <div>
                            <h2 class="font-semibold text-slate-900">
                                Core Modules
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Everything needed for daily store operations
                            </p>
                        </div>

                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <i data-lucide="layers" class="w-5 h-5"></i>
                        </div>
                    </div>

                    <div class="p-6">
                        <ul class="space-y-4 text-sm">
                            <li class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                    <i data-lucide="package" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">Categories &amp; Stock Control</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Organize clothing items and spot low stock early.</p>
                                </div>
                            </li>

                            <li class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                    <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">Sales &amp; Customer Payments</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Record daily sales and track customer balances smoothly.</p>
                                </div>
                            </li>

                            <li class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">Purchases, Expenses &amp; Reports</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Monitor supplier orders, expenses, and business reports.</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                </section>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="py-6 text-center text-xs text-slate-400">
        Clothing Shop POS
    </footer>

    <script>
        lucide.createIcons();
    </script>

</body>
</html>