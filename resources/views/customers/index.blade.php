@extends('layouts.app')

@section('title', 'Customer Management - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Customer Management
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Manage your customer information and outstanding balances.
            </p>
        </div>

        <a href="{{ route('customers.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="user-plus" class="w-4 h-4"></i>

            Add New Customer

        </a>

    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Customers Table -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex items-center justify-between">

            <h2 class="font-semibold text-slate-900">
                All Customers
            </h2>

            <span class="text-xs text-slate-500">
                Total: {{ method_exists($customers, 'total') ? $customers->total() : count($customers) }}
            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <th class="py-4 px-6">ID</th>
                        <th class="py-4 px-6">Name</th>
                        <th class="py-4 px-6">Phone</th>
                        <th class="py-4 px-6">Email</th>
                        <th class="py-4 px-6">Total Due</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 text-sm">

                    @forelse($customers as $customer)

                        <tr class="hover:bg-slate-50">

                            <td class="py-4 px-6 text-slate-500">
                                #{{ $customer->id }}
                            </td>

                            <td class="py-4 px-6 font-semibold text-slate-900">
                                {{ $customer->name }}
                            </td>

                            <td class="py-4 px-6 text-slate-600">
                                @forelse($customer->phones as $phone)
                                    <div class="flex items-center gap-1.5 mb-1 last:mb-0">
                                        <span>{{ $phone->phone }}</span>

                                        @if($phone->is_primary)
                                            <span class="px-1.5 py-0.5 text-[10px] font-semibold text-indigo-700 bg-indigo-50 rounded">
                                                Primary
                                            </span>
                                        @endif
                                    </div>
                                @empty
                                    {{ $customer->phone ?? '-' }}
                                @endforelse
                            </td>

                            <td class="py-4 px-6 text-slate-600">
                                {{ $customer->email ?? '-' }}
                            </td>

                            <td class="py-4 px-6 font-semibold {{ $customer->total_due > 0 ? 'text-rose-600' : 'text-slate-700' }}">
                                {{ number_format($customer->total_due, 2) }}
                            </td>

                            <td class="py-4 px-6">
                                @if($customer->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-6">

                                <div class="flex justify-end items-center gap-2">

                                    <a href="{{ route('customers.show', $customer) }}"
                                       class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-sky-50 text-sky-600 hover:bg-sky-100 text-xs font-semibold transition">

                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        View

                                    </a>

                                    <a href="{{ route('customers.edit', $customer) }}"
                                       class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 text-xs font-semibold transition">

                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        Edit

                                    </a>

                                    <button type="button"
                                            onclick="openDeleteModal('{{ route('customers.destroy', $customer) }}', '{{ addslashes($customer->name) }}')"
                                            class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-semibold transition">

                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        Delete

                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                No customers found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($customers->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $customers->links() }}
            </div>
        @endif

    </section>

    <!-- Custom Delete Confirmation Modal -->
    <div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl border border-slate-200">

            <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>

            <h3 class="text-lg font-bold text-slate-900 text-center">
                Delete Customer?
            </h3>

            <p class="text-sm text-slate-500 text-center mt-2">
                Are you sure you want to delete <strong id="delete-item-name" class="text-slate-800"></strong>? This action cannot be undone.
            </p>

            <form id="delete-form" method="POST" class="flex items-center gap-3 mt-6">
                @csrf
                @method('DELETE')

                <button type="button"
                        onclick="closeDeleteModal()"
                        class="flex-1 py-2.5 rounded-xl text-sm font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                    Cancel
                </button>

                <button type="submit"
                        class="flex-1 py-2.5 rounded-xl text-sm font-semibold bg-rose-600 hover:bg-rose-700 text-white transition">
                    Yes, Delete
                </button>
            </form>

        </div>
    </div>

@endsection

@push('scripts')
    <script>
        /**
         * Open the delete confirmation modal and bind the target route and customer name.
         */
        function openDeleteModal(actionUrl, name) {
            document.getElementById('delete-form').action = actionUrl;
            document.getElementById('delete-item-name').textContent = name;
            const modal = document.getElementById('delete-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        /**
         * Close the delete confirmation modal.
         */
        function closeDeleteModal() {
            const modal = document.getElementById('delete-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endpush