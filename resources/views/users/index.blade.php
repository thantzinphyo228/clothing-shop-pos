
@extends('layouts.app')

@section('title', 'User Management - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                User Management
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Manage system users and accounts.
            </p>
        </div>

        <a href="{{ route('users.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl">

            <i data-lucide="user-plus" class="w-4 h-4"></i>

            Add New User

        </a>

    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->has('delete'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl">
            {{ $errors->first('delete') }}
        </div>
    @endif

    <!-- Users Table -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">

            <h2 class="font-semibold text-slate-900">
                System Users
            </h2>

            <span class="text-xs text-slate-500">
                Total: {{ count($users) }}
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">

                        <th class="py-4 px-6">ID</th>
                        <th class="py-4 px-6">Name</th>
                        <th class="py-4 px-6">Email</th>
                        <th class="py-4 px-6">Created At</th>
                        <th class="py-4 px-6 text-right">Actions</th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 text-sm">

                    @forelse($users as $user)

                        <tr class="hover:bg-slate-50">

                            <td class="py-4 px-6 text-slate-500">
                                #{{ $user['id'] }}
                            </td>

                            <td class="py-4 px-6 font-semibold text-slate-900">
                                {{ $user['name'] }}
                            </td>

                            <td class="py-4 px-6 text-slate-600">
                                {{ $user['email'] }}
                            </td>

                            <td class="py-4 px-6 text-slate-500">
                                {{ $user['created_at'] ?? 'N/A' }}
                            </td>

                            <td class="py-4 px-6">

                                <div class="flex justify-end items-center gap-2">

                                    <a href="{{ route('users.edit', $user['id']) }}"
                                       class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 text-xs font-semibold">

                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>

                                        Edit

                                    </a>

                                    <form method="POST"
                                          action="{{ route('users.destroy', $user['id']) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this user?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-semibold">

                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>

                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                No users found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

@endsection
