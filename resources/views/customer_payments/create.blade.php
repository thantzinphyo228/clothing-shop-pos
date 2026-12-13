@extends('layouts.app')

@section('title', 'Record Customer Payment - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Record Customer Payment
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Log a payment received from a customer.
            </p>
        </div>

        <a href="{{ route('customer-payments.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>

            Back to Payments

        </a>

    </div>

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl">
            <p class="font-semibold text-sm mb-1.5">Please fix the following errors:</p>
            <ul class="list-disc list-inside text-sm space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Record Payment Form Card -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden max-w-3xl">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">
                Payment Details
            </h2>

            <span class="text-xs text-slate-500">
                New Payment
            </span>
        </div>

        <form action="{{ route('customer-payments.store') }}" method="POST" class="p-6 space-y-5">
            @csrf

            <div>
                <label for="customer_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Customer <span class="text-rose-500">*</span>
                </label>

                <select
                    id="customer_id"
                    name="customer_id"
                    required
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                >
                    <option value="">Select Customer</option>

                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} - Outstanding: {{ number_format($customer->total_due, 2) }}
                        </option>
                    @endforeach
                </select>

                @error('customer_id')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="payment_date" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Payment Date <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="date"
                        id="payment_date"
                        name="payment_date"
                        value="{{ old('payment_date', date('Y-m-d')) }}"
                        required
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('payment_date')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Payment Amount <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        step="0.01"
                        min="0.01"
                        value="{{ old('amount') }}"
                        placeholder="0.00"
                        required
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('amount')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div>
                <label for="payment_method" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Payment Method <span class="text-rose-500">*</span>
                </label>

                <select
                    id="payment_method"
                    name="payment_method"
                    required
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                >
                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="kpay" {{ old('payment_method') == 'kpay' ? 'selected' : '' }}>KPay</option>
                    <option value="wavepay" {{ old('payment_method') == 'wavepay' ? 'selected' : '' }}>WavePay</option>
                    <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                </select>

                @error('payment_method')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Notes
                </label>

                <textarea
                    id="notes"
                    name="notes"
                    rows="3"
                    placeholder="Optional payment reference or notes..."
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition resize-y"
                >{{ old('notes') }}</textarea>

                @error('notes')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-5 border-t border-slate-200">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition"
                >
                    <i data-lucide="check" class="w-4 h-4"></i>
                    Save Payment
                </button>

                <a
                    href="{{ route('customer-payments.index') }}"
                    class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition"
                >
                    Cancel
                </a>
            </div>

        </form>

    </section>

@endsection