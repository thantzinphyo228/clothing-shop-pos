@extends('layouts.app')

@section('title', 'Edit Product - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Edit Product
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Update product information and inventory details.
            </p>
        </div>

        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>

            Back to Products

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

    <!-- Edit Product Form Card -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden max-w-3xl">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">
                Product Information
            </h2>

            <span class="text-xs font-medium text-slate-500">
                ID: #{{ $product->id }}
            </span>
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Product Name <span class="text-rose-500">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $product->name) }}"
                    maxlength="150"
                    required
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                >

                @error('name')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="sku" class="block text-sm font-medium text-slate-700 mb-1.5">
                        SKU <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="sku"
                        name="sku"
                        value="{{ old('sku', $product->sku) }}"
                        maxlength="100"
                        required
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('sku')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="barcode" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Barcode
                    </label>

                    <input
                        type="text"
                        id="barcode"
                        name="barcode"
                        value="{{ old('barcode', $product->barcode) }}"
                        maxlength="100"
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('barcode')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div>
                <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Category
                </label>

                <select
                    id="category_id"
                    name="category_id"
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                >
                    <option value="">Select Category</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="size" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Size
                    </label>

                    <input
                        type="text"
                        id="size"
                        name="size"
                        value="{{ old('size', $product->size) }}"
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('size')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="color" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Color
                    </label>

                    <input
                        type="text"
                        id="color"
                        name="color"
                        value="{{ old('color', $product->color) }}"
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('color')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="purchase_price" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Purchase Price <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="purchase_price"
                        name="purchase_price"
                        step="0.01"
                        min="0"
                        value="{{ old('purchase_price', $product->purchase_price) }}"
                        required
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('purchase_price')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="selling_price" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Selling Price <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="selling_price"
                        name="selling_price"
                        step="0.01"
                        min="0"
                        value="{{ old('selling_price', $product->selling_price) }}"
                        required
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('selling_price')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="stock_quantity" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Stock Quantity <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="stock_quantity"
                        name="stock_quantity"
                        min="0"
                        value="{{ old('stock_quantity', $product->stock_quantity) }}"
                        required
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('stock_quantity')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="min_stock_level" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Minimum Stock Level <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="min_stock_level"
                        name="min_stock_level"
                        min="0"
                        value="{{ old('min_stock_level', $product->min_stock_level) }}"
                        required
                        class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    >

                    @error('min_stock_level')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition resize-y"
                >{{ old('description', $product->description) }}</textarea>

                @error('description')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-200 rounded-xl">
                <div>
                    <p class="text-sm font-semibold text-slate-800">Active Product</p>
                    <p class="text-xs text-slate-500">Make this product available for sale</p>
                </div>

                <label class="relative inline-flex items-center cursor-pointer">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        class="sr-only peer"
                        {{ old('is_active', $product->is_active) ? 'checked' : '' }}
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
                    Update Product
                </button>

                <a
                    href="{{ route('products.index') }}"
                    class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition"
                >
                    Cancel
                </a>
            </div>

        </form>

    </section>

@endsection