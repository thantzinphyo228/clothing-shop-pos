@extends('layouts.app')

@section('title', 'Role Permissions - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Role Permissions
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Manage access permissions for each role.
            </p>
        </div>

        <a href="{{ route('roles.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="arrow-left" class="w-4 h-4"></i>

            Back to Roles

        </a>

    </div>

    <!-- Messages -->
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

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

    <!-- Selected Role Summary Card -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Selected Role
                </p>
                <h2 class="text-xl font-bold text-slate-900 mt-1">
                    {{ $role['name'] }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    {{ $role['description'] ?? 'No description' }}
                </p>
            </div>

            <div class="bg-indigo-50 border border-indigo-100 text-indigo-700 rounded-xl px-5 py-3 shrink-0">
                <p class="text-xs font-medium text-indigo-600">Assigned Permissions</p>
                <p class="text-2xl font-bold mt-0.5">
                    {{ count($assignedPermissions) }}
                </p>
            </div>

        </div>
    </section>

    <!-- Permissions Assignment Form -->
    <form action="{{ route('roles.permissions.update', $role['id']) }}" method="POST">
        @csrf
        @method('PUT')

        @php
            $assignedIds = collect($assignedPermissions)->pluck('id')->toArray();
        @endphp

        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-slate-900">
                        Available Permissions
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Select the permissions this role can access.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button"
                            onclick="setAllPermissions(true)"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 text-xs font-semibold transition">
                        <i data-lucide="check-square" class="w-3.5 h-3.5"></i>
                        Select All
                    </button>

                    <button type="button"
                            onclick="setAllPermissions(false)"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 text-xs font-semibold transition">
                        <i data-lucide="square" class="w-3.5 h-3.5"></i>
                        Clear All
                    </button>
                </div>
            </div>

            <div class="p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                    @foreach ($permissions as $permission)
                        <label class="flex items-start gap-3 p-4 border border-slate-200 rounded-xl hover:bg-slate-50 hover:border-indigo-200 cursor-pointer transition">

                            <input
                                type="checkbox"
                                name="permission_ids[]"
                                value="{{ $permission['id'] }}"
                                {{ in_array($permission['id'], old('permission_ids', $assignedIds)) ? 'checked' : '' }}
                                class="permission-checkbox mt-0.5 w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500"
                            >

                            <span class="min-w-0">
                                <span class="block text-sm font-semibold text-slate-800">
                                    {{ $permission['name'] }}
                                </span>

                                <span class="block text-xs text-slate-500 mt-0.5">
                                    {{ $permission['description'] ?? 'No description' }}
                                </span>
                            </span>

                        </label>
                    @endforeach

                </div>

                @if (count($permissions) === 0)
                    <div class="py-12 text-center text-sm text-slate-400">
                        No permissions available.
                    </div>
                @endif

            </div>

            <div class="p-5 bg-slate-50/50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-end gap-3">
                <a href="{{ route('roles.index') }}"
                   class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                    Cancel
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    Save Permissions
                </button>
            </div>

        </section>

    </form>

@endsection

@push('scripts')
    <script>
        /**
         * Toggle all permission checkboxes on or off.
         */
        function setAllPermissions(checked) {
            document.querySelectorAll('.permission-checkbox').forEach(function (checkbox) {
                checkbox.checked = checked;
            });
        }
    </script>
@endpush