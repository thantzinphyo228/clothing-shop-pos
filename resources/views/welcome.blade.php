<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome - Clothing Shop POS</title>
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
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex flex-col">

    <!-- Top Navigation -->
    <header class="bg-white/90 backdrop-blur border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white shadow-md shadow-indigo-500/25">
                    <i data-lucide="shirt" class="w-5 h-5"></i>
                </div>
                <span class="font-bold text-slate-900 text-lg tracking-tight">Clothing POS</span>
            </div>

            @if (Route::has('login'))
                <nav class="flex items-center gap-2.5">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-sm shadow-indigo-500/20 transition-all">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            <span>Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-indigo-600 px-3.5 py-2 rounded-xl transition-colors">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-sm shadow-indigo-500/20 transition-all">
                                <span>Register</span>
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
                    <span>Retail & Inventory Management System</span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-bold text-slate-900 tracking-tight leading-tight">
                    Manage your clothing shop <span class="text-indigo-600">smarter & faster.</span>
                </h1>

                <p class="text-base text-slate-600 leading-relaxed max-w-2xl">
                    Track categories, products, low-stock alerts, daily sales, supplier purchases, customer payments, and expenses in one clean and organized workspace.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-6 py-3 rounded-xl shadow-sm shadow-indigo-500/25 transition-all">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            <span>Go to Dashboard</span>
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-6 py-3 rounded-xl shadow-sm shadow-indigo-500/25 transition-all">
                                <i data-lucide="log-in" class="w-4 h-4"></i>
                                <span>Sign In to POS</span>
                            </a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-sm font-semibold px-6 py-3 rounded-xl transition-all">
                                <span>Create Account</span>
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right Feature Card -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-7 space-y-5">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Core Modules</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Everything needed for daily store operations</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <i data-lucide="layers" class="w-5 h-5"></i>
                        </div>
                    </div>

                    <ul class="space-y-3.5 text-sm">
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="package" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900">Categories & Stock Control</p>
                                <p class="text-xs text-slate-500">Organize clothing items and spot low stock early.</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="banknote" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900">Sales & Customer Payments</p>
                                <p class="text-xs text-slate-500">Record daily sales and track customer balances smoothly.</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900">Purchases, Expenses & Reports</p>
                                <p class="text-xs text-slate-500">Monitor supplier orders, expenses, and business reports.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-6 text-center text-xs text-slate-400">
        Clothing Shop POS | Business Management System
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
