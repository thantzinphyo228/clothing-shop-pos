@extends('layouts.app')

@section('title', 'Customer Payments - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Customer Payments
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Track and record customer credit payments.
            </p>
        </div>

        <a href="{{ route('customer-payments.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="plus" class="w-4 h-4"></i>

            Record New Payment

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

    <!-- Payments Table -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">

            <h2 class="font-semibold text-slate-900">
                Payment History
            </h2>

            <span class="text-xs text-slate-500">
                Total: {{ method_exists($payments, 'total') ? $payments->total() : count($payments) }}
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <th class="py-4 px-6">Payment Number</th>
                        <th class="py-4 px-6">Customer</th>
                        <th class="py-4 px-6">Payment Date</th>
                        <th class="py-4 px-6">Amount</th>
                        <th class="py-4 px-6">Payment Method</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 text-sm">

                    @forelse ($payments as $payment)

                        <tr class="hover:bg-slate-50">

                            <td class="py-4 px-6 font-mono text-xs font-semibold text-indigo-600">
                                {{ $payment->payment_number }}
                            </td>

                            <td class="py-4 px-6 font-semibold text-slate-900">
                                {{ $payment->customer->name }}
                            </td>

                            <td class="py-4 px-6 text-slate-500">
                                {{ $payment->payment_date->format('Y-m-d') }}
                            </td>

                            <td class="py-4 px-6 font-semibold text-emerald-600">
                                {{ number_format($payment->amount, 2) }}
                            </td>

                            <td class="py-4 px-6">
                                @php
                                    $methodColors = [
                                        'cash' => 'bg-emerald-50 text-emerald-700',
                                        'kpay' => 'bg-sky-50 text-sky-700',
                                        'wavepay' => 'bg-amber-50 text-amber-700',
                                        'bank' => 'bg-indigo-50 text-indigo-700',
                                    ];
                                    $badgeClass = $methodColors[strtolower($payment->payment_method)] ?? 'bg-slate-100 text-slate-700';
                                @endphp

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ ucfirst($payment->payment_method) }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                No customer payments found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($payments->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $payments->links() }}
            </div>
        @endif

    </section>

@endsection