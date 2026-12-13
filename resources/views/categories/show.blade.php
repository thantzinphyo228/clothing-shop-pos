@extends('layouts.app')

@section('title', 'Category Details - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Category Details
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                View full information for this category.
            </p>
        </div>

        <a href="{{ route('categories.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>

            Back to Categories

        </a>

    </div>

    <!-- Category Details Card -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden max-w-3xl">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">
                Category Information
            </h2>

            @if($category->is_active)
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
                    <dt class="font-medium text-slate-500">ID</dt>
                    <dd class="sm:col-span-2 text-slate-900 font-medium">#{{ $category->id }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Name</dt>
                    <dd class="sm:col-span-2 text-slate-900 font-semibold">{{ $category->name }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Slug</dt>
                    <dd class="sm:col-span-2 text-slate-600 font-mono text-xs">{{ $category->slug }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Description</dt>
                    <dd class="sm:col-span-2 text-slate-700">{{ $category->description ?? 'No description' }}</dd>
                </div>

                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <dt class="font-medium text-slate-500">Created At</dt>
                    <dd class="sm:col-span-2 text-slate-600">{{ $category->created_at->format('Y-m-d H:i') }}</dd>
                </div>

            </dl>
        </div>

        <div class="p-5 bg-slate-50/50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center gap-3">
            <a href="{{ route('categories.edit', $category) }}"
               class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                <i data-lucide="pencil" class="w-4 h-4"></i>
                Edit Category
            </a>

            <a href="{{ route('categories.index') }}"
               class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                Back to List
            </a>
        </div>

    </section>

@endsection