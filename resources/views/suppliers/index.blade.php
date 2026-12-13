@extends('layouts.app')

@section('title', 'Supplier Management - Clothing Shop POS')

@section('content')

    <!-- Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Supplier Management
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Manage your clothing suppliers and contact information.
            </p>
        </div>

        <a href="{{ route('suppliers.create') }}"
           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition">

            <i data-lucide="plus" class="w-4 h-4"></i>

            Add New Supplier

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

    <!-- Suppliers Table -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">

            <div class="flex items-center gap-3">
                <h2 class="font-semibold text-slate-900">
                    Supplier List
                </h2>

                <span class="text-xs text-slate-500">
                    Total: {{ method_exists($suppliers, 'total') ? $suppliers->total() : count($suppliers) }}
                </span>
            </div>

            <div class="relative w-full sm:w-64">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search suppliers..."
                    class="w-full pl-9 pr-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition"
                >
            </div>

        </div>

        <div class="overflow-x-auto">

            <table id="supplierTable" class="w-full text-left">

                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <th class="py-4 px-4">ID</th>
                        <th class="py-4 px-4">Supplier Name</th>
                        <th class="py-4 px-4">Company</th>
                        <th class="py-4 px-4">Contact Person</th>
                        <th class="py-4 px-4">Phone</th>
                        <th class="py-4 px-4">Email</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200 text-sm">

                    @forelse($suppliers as $supplier)

                        <tr class="supplier-row hover:bg-slate-50">

                            <td class="py-4 px-4 text-slate-500">
                                #{{ $supplier->id }}
                            </td>

                            <td class="py-4 px-4 font-semibold text-slate-900 whitespace-nowrap">
                                {{ $supplier->name }}
                            </td>

                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                {{ $supplier->company_name ?? '-' }}
                            </td>

                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                {{ $supplier->contact_person ?? '-' }}
                            </td>

                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                {{ $supplier->phone ?? '-' }}
                            </td>

                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                {{ $supplier->email ?? '-' }}
                            </td>

                            <td class="py-4 px-4">
                                @if($supplier->is_active)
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

                            <td class="py-4 px-4">

                                <div class="flex justify-end items-center gap-2">

                                    <a href="{{ route('suppliers.show', $supplier) }}"
                                       class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-sky-50 text-sky-600 hover:bg-sky-100 text-xs font-semibold transition">

                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        View

                                    </a>

                                    <a href="{{ route('suppliers.edit', $supplier) }}"
                                       class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 text-xs font-semibold transition">

                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        Edit

                                    </a>

                                    <button type="button"
                                            onclick="openDeleteModal('{{ route('suppliers.destroy', $supplier) }}', '{{ addslashes($supplier->name) }}')"
                                            class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-semibold transition">

                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        Delete

                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                No suppliers found. Add your first supplier.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($suppliers->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $suppliers->links() }}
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
                Delete Supplier?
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
         * Open the delete confirmation modal and bind the target route and supplier name.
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

        /**
         * Live table filtering across visible supplier rows.
         */
        document.getElementById('searchInput').addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            document.querySelectorAll('#supplierTable tbody tr.supplier-row').forEach(function (row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    </script>
@endpush