@extends('layouts.app')

@section('title', 'Expense Details - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Expense Details
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                View full information for this expense record.
            </p>
        </div>

        <a href="{{ route('expenses.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>

            Back to Expenses

        </a>

    </div>

    <!-- Expense Details Card -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden max-w-3xl">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">
                Expense Information
            </h2>

            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 font-mono">
                {{ $expense->expense_number }}
            </span>
        </div>

        <div class="p-6">
            <dl class="divide-y divide-slate-100 text-sm">

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Expense Number</dt>
                    <dd class="sm:col-span-2 text-indigo-600 font-mono font-semibold">{{ $expense->expense_number }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Category</dt>
                    <dd class="sm:col-span-2 text-slate-900 font-medium">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-700">
                            {{ $expense->category }}
                        </span>
                    </dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Title</dt>
                    <dd class="sm:col-span-2 text-slate-900 font-semibold">{{ $expense->title }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Expense Date</dt>
                    <dd class="sm:col-span-2 text-slate-700">{{ $expense->expense_date->format('Y-m-d') }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Amount</dt>
                    <dd class="sm:col-span-2 text-rose-600 font-bold text-base">{{ number_format($expense->amount, 2) }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Payment Method</dt>
                    <dd class="sm:col-span-2">
                        @php
                            $methodColors = [
                                'cash' => 'bg-emerald-50 text-emerald-700',
                                'kpay' => 'bg-sky-50 text-sky-700',
                                'wavepay' => 'bg-amber-50 text-amber-700',
                                'bank' => 'bg-indigo-50 text-indigo-700',
                            ];
                            $badgeClass = $methodColors[strtolower($expense->payment_method)] ?? 'bg-slate-100 text-slate-700';
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                            {{ strtoupper($expense->payment_method) }}
                        </span>
                    </dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Notes</dt>
                    <dd class="sm:col-span-2 text-slate-700">{{ $expense->notes ?? 'N/A' }}</dd>
                </div>

            </dl>
        </div>

        <div class="p-5 bg-slate-50/50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center gap-3">
            <a href="{{ route('expenses.index') }}"
               class="inline-flex items-center justify-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Back to Expenses
            </a>
        </div>

    </section>

@endsection