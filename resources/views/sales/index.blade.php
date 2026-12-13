@extends('layouts.app')

@section('title', 'Sales Management - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Sales Management
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Manage customer sales, invoices, and payment statuses.
            </p>
        </div>

        <a href="{{ route('sales.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="plus" class="w-4 h-4"></i>

            New Sale

        </a>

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

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Sales Table -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">

            <h2 class="font-semibold text-slate-900">
                All Sales
            </h2>

            <span class="text-xs text-slate-500">
                Total: {{ method_exists($sales, 'total') ? $sales->total() : count($sales) }}
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <th class="py-4 px-4">Sale Number</th>
                        <th class="py-4 px-4">Customer</th>
                        <th class="py-4 px-4">Date</th>
                        <th class="py-4 px-4">Total Amount</th>
                        <th class="py-4 px-4">Paid</th>
                        <th class="py-4 px-4">Due</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 text-sm">

                    @forelse($sales as $sale)

                        <tr class="hover:bg-slate-50">

                            <td class="py-4 px-4 font-mono text-xs font-semibold text-indigo-600 whitespace-nowrap">
                                {{ $sale->sale_number }}
                            </td>

                            <td class="py-4 px-4 font-semibold text-slate-900 whitespace-nowrap">
                                {{ $sale->customer->name ?? 'Walk-in Customer' }}
                            </td>

                            <td class="py-4 px-4 text-slate-500 whitespace-nowrap">
                                {{ $sale->sale_date }}
                            </td>

                            <td class="py-4 px-4 font-semibold text-slate-900 whitespace-nowrap">
                                {{ number_format($sale->total_amount, 2) }}
                            </td>

                            <td class="py-4 px-4 font-medium text-emerald-600 whitespace-nowrap">
                                {{ number_format($sale->paid_amount, 2) }}
                            </td>

                            <td class="py-4 px-4 font-semibold {{ $sale->due_amount > 0 ? 'text-rose-600' : 'text-slate-600' }} whitespace-nowrap">
                                {{ number_format($sale->due_amount, 2) }}
                            </td>

                            <td class="py-4 px-4">
                                @php
                                    $status = strtolower($sale->status);
                                    $statusClass = match($status) {
                                        'paid', 'completed' => 'bg-emerald-50 text-emerald-700',
                                        'partial' => 'bg-amber-50 text-amber-700',
                                        default => 'bg-rose-50 text-rose-700',
                                    };
                                @endphp

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst($sale->status) }}
                                </span>
                            </td>

                            <td class="py-4 px-4">
                                <div class="flex justify-end items-center gap-2">
                                    <a href="{{ route('sales.show', $sale) }}"
                                       class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-sky-50 text-sky-600 hover:bg-sky-100 text-xs font-semibold transition">

                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        View

                                    </a>
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                No sales found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($sales->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $sales->links() }}
            </div>
        @endif

    </section>

@endsection