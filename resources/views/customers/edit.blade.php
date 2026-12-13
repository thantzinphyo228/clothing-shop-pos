@extends('layouts.app')

@section('title', 'Edit Customer - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Edit Customer
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Update the customer information below.
            </p>
        </div>

        <a href="{{ route('customers.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>

            Back to Customers

        </a>

    </div>

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl">
            <p class="font-semibold text-sm mb-1.5">Please fix the following errors:</p>
            <ul class="list-disc list-inside text-sm space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Edit Customer Form Card -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden max-w-3xl">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">
                Customer Information
            </h2>

            <span class="text-xs font-medium text-slate-500">
                ID: #{{ $customer->id }}
            </span>
        </div>

        <form action="{{ route('customers.update', $customer) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Customer Name <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $customer->name) }}"
                        required
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('name')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                @php
                    $phoneValues = old(
                        'phones',
                        $customer->phones->isNotEmpty()
                            ? $customer->phones->pluck('phone')->all()
                            : ($customer->phone ? [$customer->phone] : [''])
                    );
                @endphp

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">
                        Phone Numbers
                    </label>

                    <div id="phone-container" class="space-y-2.5">
                        @foreach ($phoneValues as $index => $phone)
                            <div class="flex items-center gap-2 phone-row">
                                <input
                                    type="text"
                                    name="phones[]"
                                    value="{{ $phone }}"
                                    placeholder="Enter phone number"
                                    class="flex-1 min-w-0 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                                >

                                <span class="phone-primary px-3 py-2.5 text-xs font-semibold text-indigo-700 bg-indigo-50 rounded-xl shrink-0 {{ $index === 0 ? '' : 'hidden' }}">
                                    Primary
                                </span>

                                <button
                                    type="button"
                                    onclick="this.parentElement.remove(); refreshPhoneRows()"
                                    class="px-3 py-2.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl shrink-0 transition"
                                >
                                    Remove
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <button
                        type="button"
                        onclick="addPhone()"
                        class="mt-2.5 inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition"
                    >
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        Add Phone
                    </button>

                    @error('phones')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror

                    @error('phones.*')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $customer->email) }}"
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('email')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="total_due" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Initial Total Due
                    </label>

                    <input
                        type="number"
                        id="total_due"
                        name="total_due"
                        value="{{ old('total_due', $customer->total_due) }}"
                        min="0"
                        step="0.01"
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('total_due')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Address
                </label>

                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition resize-y"
                >{{ old('address', $customer->address) }}</textarea>

                @error('address')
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
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition resize-y"
                >{{ old('notes', $customer->notes) }}</textarea>

                @error('notes')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-200 rounded-xl">
                <div>
                    <p class="text-sm font-semibold text-slate-800">Active Customer</p>
                    <p class="text-xs text-slate-500">Allow this customer to be selected in sales</p>
                </div>

                <label class="relative inline-flex items-center cursor-pointer">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        class="sr-only peer"
                        {{ old('is_active', $customer->is_active) ? 'checked' : '' }}
                    >
                    <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-5 border-t border-slate-200">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition"
                >
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Update Customer
                </button>

                <a
                    href="{{ route('customers.index') }}"
                    class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition"
                >
                    Cancel
                </a>
            </div>

        </form>

    </section>

@endsection

@push('scripts')
    <script>
        /**
         * Ensure only the first phone row displays the Primary badge.
         */
        function refreshPhoneRows() {
            document.querySelectorAll('#phone-container .phone-row').forEach(function (row, index) {
                const badge = row.querySelector('.phone-primary');
                if (badge) {
                    badge.classList.toggle('hidden', index !== 0);
                }
            });
        }

        /**
         * Append a new phone number input row and update the Primary badge state.
         */
        function addPhone() {
            const container = document.getElementById('phone-container');

            const row = document.createElement('div');
            row.className = 'flex items-center gap-2 phone-row';

            row.innerHTML = `
                <input
                    type="text"
                    name="phones[]"
                    placeholder="Enter another phone number"
                    class="flex-1 min-w-0 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                >

                <span class="phone-primary px-3 py-2.5 text-xs font-semibold text-indigo-700 bg-indigo-50 rounded-xl shrink-0 hidden">
                    Primary
                </span>

                <button
                    type="button"
                    onclick="this.parentElement.remove(); refreshPhoneRows()"
                    class="px-3 py-2.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl shrink-0 transition"
                >
                    Remove
                </button>
            `;

            container.appendChild(row);
            refreshPhoneRows();
        }

        refreshPhoneRows();
    </script>
@endpush