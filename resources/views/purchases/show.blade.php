@extends('layouts.app')

@section('title', 'Purchase Details - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Purchase Details
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                View complete purchase order and payment summary.
            </p>
        </div>

        <a href="{{ route('purchases.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>

            Back to Purchases

        </a>

    </div>

    <!-- Purchase Info Card -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">
                Purchase Information
            </h2>

            @php
                $status = strtolower($purchase->status);
                $statusClass = match($status) {
                    'paid', 'completed' => 'bg-emerald-50 text-emerald-700',
                    'partial' => 'bg-amber-50 text-amber-700',
                    default => 'bg-rose-50 text-rose-700',
                };
            @endphp

            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                {{ ucfirst($purchase->status) }}
            </span>
        </div>

        <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">

            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80">
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                    Purchase Number
                </span>
                <span class="font-mono font-semibold text-indigo-600">
                    {{ $purchase->purchase_number }}
                </span>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80">
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                    Supplier
                </span>
                <span class="font-semibold text-slate-900">
                    {{ $purchase->supplier->name ?? 'N/A' }}
                </span>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80">
                <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                    Purchase Date
                </span>
                <span class="font-semibold text-slate-900">
                    {{ $purchase->purchase_date }}
                </span>
            </div>

        </div>

    </section>

    <!-- Purchased Products Table -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">
                Purchased Products
            </h2>

            <span class="text-xs text-slate-500">
                Items: {{ count($purchase->items) }}
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <th class="py-4 px-6">Product</th>
                        <th class="py-4 px-6">Quantity</th>
                        <th class="py-4 px-6">Unit Cost</th>
                        <th class="py-4 px-6">Discount</th>
                        <th class="py-4 px-6 text-right">Total Cost</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 text-sm">

                    @forelse($purchase->items as $item)

                        <tr class="hover:bg-slate-50">

                            <td class="py-4 px-6 font-semibold text-slate-900">
                                {{ $item->product->name ?? 'Product Deleted' }}
                            </td>

                            <td class="py-4 px-6 text-slate-600">
                                {{ $item->quantity }}
                            </td>

                            <td class="py-4 px-6 text-slate-600">
                                {{ number_format($item->unit_cost, 2) }}
                            </td>

                            <td class="py-4 px-6 text-slate-600">
                                {{ number_format($item->discount, 2) }}
                            </td>

                            <td class="py-4 px-6 font-semibold text-slate-900 text-right">
                                {{ number_format($item->total_cost, 2) }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                No items found for this purchase.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    <!-- Notes & Payment Summary -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">
                    Notes
                </h2>
            </div>

            <div class="p-6">
                <p class="text-sm text-slate-600">
                    {{ $purchase->notes ?? 'No notes' }}
                </p>
            </div>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">
                    Payment Summary
                </h2>
            </div>

            <div class="p-6">
                <dl class="space-y-3 text-sm">

                    <div class="flex justify-between text-slate-600">
                        <dt>Subtotal</dt>
                        <dd class="font-medium text-slate-900">{{ number_format($purchase->subtotal, 2) }}</dd>
                    </div>

                    <div class="flex justify-between text-slate-600">
                        <dt>Discount</dt>
                        <dd class="font-medium text-slate-900">{{ number_format($purchase->discount, 2) }}</dd>
                    </div>

                    <div class="flex justify-between text-slate-600">
                        <dt>Tax</dt>
                        <dd class="font-medium text-slate-900">{{ number_format($purchase->tax, 2) }}</dd>
                    </div>

                    <div class="flex justify-between pt-3 border-t border-slate-200 text-base font-bold text-slate-900">
                        <dt>Total Amount</dt>
                        <dd>{{ number_format($purchase->total_amount, 2) }}</dd>
                    </div>

                    <div class="flex justify-between text-emerald-600 font-semibold">
                        <dt>Paid Amount</dt>
                        <dd>{{ number_format($purchase->paid_amount, 2) }}</dd>
                    </div>

                    <div class="flex justify-between {{ $purchase->due_amount > 0 ? 'text-rose-600' : 'text-slate-600' }} font-semibold">
                        <dt>Due Amount</dt>
                        <dd>{{ number_format($purchase->due_amount, 2) }}</dd>
                    </div>

                </dl>
            </div>
        </section>

    </div>

@endsection