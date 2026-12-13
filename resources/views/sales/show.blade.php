@extends('layouts.app')

@section('title', 'Sale Details - ' . $sale->sale_number . ' - Clothing Shop POS')

@push('styles')
    <style>
        @media print {
            @page { margin: 5mm; }
            body { background: white !important; }
            aside, header, footer, .no-print { display: none !important; }
            main { max-width: none !important; width: 100% !important; padding: 0 !important; margin: 0 !important; }
            .print-card { border: none !important; box-shadow: none !important; }
        }
    </style>
@endpush

@section('content')

    <!-- Heading -->
    <div class="no-print flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Sale Details
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                View invoice items, payment summary, and print receipt.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button
                type="button"
                onclick="window.print()"
                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition"
            >
                <i data-lucide="printer" class="w-4 h-4"></i>
                Print Receipt
            </button>

            <a href="{{ route('sales.index') }}"
               class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">

                <i data-lucide="arrow-left" class="w-4 h-4"></i>

                Back to Sales

            </a>
        </div>

    </div>

    <!-- Sale Info Card -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden print-card">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">
                Sale Information
            </h2>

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

        <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">

            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80">
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                    Sale Number
                </span>
                <span class="font-mono font-semibold text-indigo-600">
                    {{ $sale->sale_number }}
                </span>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80">
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                    Customer
                </span>
                <span class="font-semibold text-slate-900">
                    {{ $sale->customer->name ?? 'Walk-in Customer' }}
                </span>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80">
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                    Sale Date
                </span>
                <span class="font-semibold text-slate-900">
                    {{ $sale->sale_date }}
                </span>
            </div>

        </div>

    </section>

    <!-- Sale Items Table -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden print-card">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">
                Sale Items
            </h2>

            <span class="text-xs text-slate-500">
                Items: {{ count($sale->items) }}
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <th class="py-4 px-6">Product</th>
                        <th class="py-4 px-6">Quantity</th>
                        <th class="py-4 px-6">Unit Price</th>
                        <th class="py-4 px-6">Discount</th>
                        <th class="py-4 px-6 text-right">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 text-sm">

                    @forelse ($sale->items as $item)

                        <tr class="hover:bg-slate-50">

                            <td class="py-4 px-6 font-semibold text-slate-900">
                                {{ $item->product->name ?? 'Deleted Product' }}
                            </td>

                            <td class="py-4 px-6 text-slate-600">
                                {{ $item->quantity }}
                            </td>

                            <td class="py-4 px-6 text-slate-600">
                                {{ number_format($item->unit_price, 2) }}
                            </td>

                            <td class="py-4 px-6 text-slate-600">
                                {{ number_format($item->discount, 2) }}
                            </td>

                            <td class="py-4 px-6 font-semibold text-slate-900 text-right">
                                {{ number_format($item->total_price, 2) }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                No items found for this sale.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    <!-- Notes & Payment Summary -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @if ($sale->notes)
            <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden print-card">
                <div class="p-5 border-b border-slate-200">
                    <h2 class="font-semibold text-slate-900">
                        Notes
                    </h2>
                </div>

                <div class="p-6">
                    <p class="text-sm text-slate-600">
                        {{ $sale->notes }}
                    </p>
                </div>
            </section>
        @endif

        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden print-card {{ !$sale->notes ? 'md:col-span-2' : '' }}">
            <div class="p-5 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">
                    Payment Summary
                </h2>
            </div>

            <div class="p-6">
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
        </section>

    </div>

@endsection