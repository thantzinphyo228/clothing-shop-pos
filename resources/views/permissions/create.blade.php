@extends('layouts.app')

@section('title', 'Create Permission - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Create New Permission
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Add a new permission to the system.
            </p>
        </div>

        <a href="{{ route('permissions.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>

            Back to Permissions

        </a>

    </div>

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl">
            <p class="font-semibold text-sm mb-1.5">Please check the following:</p>
            <ul class="list-disc list-inside text-sm space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Create Permission Form Card -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden max-w-3xl">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">
                Permission Information
            </h2>

            <span class="text-xs text-slate-500">
                New Permission
            </span>
        </div>

        <form action="{{ route('permissions.store') }}" method="POST" class="p-6 space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Permission Name <span class="text-rose-500">*</span>
                </label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Example: view_products"
                    required
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                >

                <p class="text-xs text-slate-400 mt-1.5">
                    Use lowercase letters and underscores.
                </p>

                @error('name')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Describe what this permission allows..."
                    class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition resize-y"
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-5 border-t border-slate-200">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition"
                >
                    <i data-lucide="key-round" class="w-4 h-4"></i>
                    Create Permission
                </button>

                <a
                    href="{{ route('permissions.index') }}"
                    class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition"
                >
                    Cancel
                </a>
            </div>

        </form>

    </section>

@endsection