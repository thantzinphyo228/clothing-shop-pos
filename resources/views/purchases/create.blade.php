@extends('layouts.app')

@section('title', 'Create New Purchase - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Create New Purchase
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Record incoming stock from suppliers.
            </p>
        </div>

        <a href="{{ route('purchases.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>

            Back to Purchases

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

    <!-- Inline Warning Banner -->
    <div id="item-warning" class="hidden items-center gap-3 bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl text-sm">
        <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600 shrink-0"></i>
        <span>At least one product is required for a purchase.</span>
    </div>

    <form action="{{ route('purchases.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Basic Info Card -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">
                    Purchase Details
                </h2>

                <span class="text-xs text-slate-500">
                    New Purchase
                </span>
            </div>

            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="supplier_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Supplier
                    </label>

                    <select
                        id="supplier_id"
                        name="supplier_id"
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >
                        <option value="">Select Supplier (Optional)</option>

                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('supplier_id')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="purchase_date" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Purchase Date <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="date"
                        id="purchase_date"
                        name="purchase_date"
                        value="{{ old('purchase_date', date('Y-m-d')) }}"
                        required
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('purchase_date')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

            </div>

        </section>

        <!-- Purchase Products Card -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">
                    Purchase Products
                </h2>

                <button
                    type="button"
                    onclick="addItem()"
                    class="inline-flex items-center gap-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 text-xs font-semibold px-3.5 py-2 rounded-xl transition"
                >
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Add Product
                </button>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-4 min-w-[220px]">Product</th>
                            <th class="py-3.5 px-4 w-28">Quantity</th>
                            <th class="py-3.5 px-4 w-36">Unit Cost</th>
                            <th class="py-3.5 px-4 w-32">Discount</th>
                            <th class="py-3.5 px-4 w-20 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody id="purchaseItems" class="divide-y divide-slate-200 text-sm">

                        <tr>
                            <td class="py-3 px-4">
                                <select
                                    name="items[0][product_id]"
                                    required
                                    class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                                >
                                    <option value="">Select Product</option>

                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">
                                            {{ $product->name }} (Stock: {{ $product->stock_quantity }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>

                            <td class="py-3 px-4">
                                <input
                                    type="number"
                                    name="items[0][quantity]"
                                    min="1"
                                    value="1"
                                    required
                                    class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                                >
                            </td>

                            <td class="py-3 px-4">
                                <input
                                    type="number"
                                    name="items[0][unit_cost]"
                                    min="0"
                                    step="0.01"
                                    value="0"
                                    required
                                    class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                                >
                            </td>

                            <td class="py-3 px-4">
                                <input
                                    type="number"
                                    name="items[0][discount]"
                                    min="0"
                                    step="0.01"
                                    value="0"
                                    class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                                >
                            </td>

                            <td class="py-3 px-4 text-right">
                                <button
                                    type="button"
                                    onclick="removeItem(this)"
                                    class="inline-flex items-center justify-center p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition"
                                    title="Remove"
                                >
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- Payment Information Card -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-200">
                <h2 class="font-semibold text-slate-900">
                    Payment Information
                </h2>
            </div>

            <div class="p-6 space-y-5">

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                    <div>
                        <label for="discount" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Purchase Discount
                        </label>

                        <input
                            type="number"
                            id="discount"
                            name="discount"
                            min="0"
                            step="0.01"
                            value="{{ old('discount', 0) }}"
                            class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                        >

                        @error('discount')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tax" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Tax
                        </label>

                        <input
                            type="number"
                            id="tax"
                            name="tax"
                            min="0"
                            step="0.01"
                            value="{{ old('tax', 0) }}"
                            class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                        >

                        @error('tax')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="paid_amount" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Paid Amount <span class="text-rose-500">*</span>
                        </label>

                        <input
                            type="number"
                            id="paid_amount"
                            name="paid_amount"
                            min="0"
                            step="0.01"
                            value="{{ old('paid_amount', 0) }}"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                        >

                        @error('paid_amount')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Notes
                    </label>

                    <textarea
                        id="notes"
                        name="notes"
                        rows="3"
                        placeholder="Optional purchase notes..."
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
                        Save Purchase
                    </button>

                    <a
                        href="{{ route('purchases.index') }}"
                        class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition"
                    >
                        Cancel
                    </a>
                </div>

            </div>

        </section>

    </form>

@endsection

@push('scripts')
    <script>
        let itemIndex = 1;

        /**
         * Append a new product row to the purchase items table.
         */
        function addItem() {
            const tbody = document.getElementById('purchaseItems');
            const row = document.createElement('tr');

            row.innerHTML = `
                <td class="py-3 px-4">
                    <select
                        name="items[${itemIndex}][product_id]"
                        required
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >
                        <option value="">Select Product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->name }} (Stock: {{ $product->stock_quantity }})
                            </option>
                        @endforeach
                    </select>
                </td>
                <td class="py-3 px-4">
                    <input
                        type="number"
                        name="items[${itemIndex}][quantity]"
                        min="1"
                        value="1"
                        required
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >
                </td>
                <td class="py-3 px-4">
                    <input
                        type="number"
                        name="items[${itemIndex}][unit_cost]"
                        min="0"
                        step="0.01"
                        value="0"
                        required
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >
                </td>
                <td class="py-3 px-4">
                    <input
                        type="number"
                        name="items[${itemIndex}][discount]"
                        min="0"
                        step="0.01"
                        value="0"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >
                </td>
                <td class="py-3 px-4 text-right">
                    <button
                        type="button"
                        onclick="removeItem(this)"
                        class="inline-flex items-center justify-center p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition"
                        title="Remove"
                    >
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </td>
            `;

            tbody.appendChild(row);
            itemIndex++;
            lucide.createIcons();
        }

        /**
         * Remove a product row if more than one exists, otherwise display an inline warning.
         */
        function removeItem(button) {
            const tbody = document.getElementById('purchaseItems');
            const warning = document.getElementById('item-warning');

            if (tbody.rows.length > 1) {
                button.closest('tr').remove();
                warning.classList.add('hidden');
                warning.classList.remove('flex');
            } else {
                warning.classList.remove('hidden');
                warning.classList.add('flex');
                setTimeout(function () {
                    warning.classList.add('hidden');
                    warning.classList.remove('flex');
                }, 3000);
            }
        }
    </script>
@endpush