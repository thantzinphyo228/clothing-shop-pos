@extends('layouts.app')

@section('title', 'Supplier Details - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Supplier Details
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                View full supplier profile and contact details.
            </p>
        </div>

        <a href="{{ route('suppliers.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>

            Back to Suppliers

        </a>

    </div>

    <!-- Supplier Details Card -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden max-w-3xl">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">
                Supplier Information
            </h2>

            @if($supplier->is_active)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Active
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    Inactive
                </span>
            @endif
        </div>

        <div class="p-6">
            <dl class="divide-y divide-slate-100 text-sm">

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Supplier ID</dt>
                    <dd class="sm:col-span-2 text-slate-900 font-medium">#{{ $supplier->id }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Supplier Name</dt>
                    <dd class="sm:col-span-2 text-slate-900 font-semibold">{{ $supplier->name }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Company Name</dt>
                    <dd class="sm:col-span-2 text-slate-700">{{ $supplier->company_name ?? '-' }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Contact Person</dt>
                    <dd class="sm:col-span-2 text-slate-700">{{ $supplier->contact_person ?? '-' }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Phone</dt>
                    <dd class="sm:col-span-2 text-slate-700">{{ $supplier->phone ?? '-' }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Email</dt>
                    <dd class="sm:col-span-2 text-slate-700">{{ $supplier->email ?? '-' }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Address</dt>
                    <dd class="sm:col-span-2 text-slate-700">{{ $supplier->address ?? '-' }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Notes</dt>
                    <dd class="sm:col-span-2 text-slate-700">{{ $supplier->notes ?? '-' }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Created At</dt>
                    <dd class="sm:col-span-2 text-slate-600">{{ $supplier->created_at?->format('Y-m-d H:i') ?? '-' }}</dd>
                </div>

            </dl>
        </div>

        <div class="p-5 bg-slate-50/50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center gap-3">
            <a href="{{ route('suppliers.edit', $supplier) }}"
               class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                <i data-lucide="pencil" class="w-4 h-4"></i>
                Edit Supplier
            </a>

            <a href="{{ route('suppliers.index') }}"
               class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                Back to List
            </a>
        </div>

    </section>

@endsection