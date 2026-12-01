@extends('layouts.admin')

@section('title', 'All Clients')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-sans text-2xl font-semibold tracking-tight text-slate-900">All Clients</h1>
            <p class="mt-1 text-sm text-slate-500">
                Manage coaching clients and auto-generated BWD client IDs.
            </p>
        </div>

        <button
            type="button"
            id="open-add-client-modal"
            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-[0_8px_20px_rgba(109,40,217,0.22)] transition hover:from-violet-700 hover:to-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Add client</span>
        </button>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Search Bar --}}
    <form method="GET" action="{{ route('admin.clients.index') }}" class="mb-6 flex flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <svg class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Search by Client ID or name..."
                class="block w-full rounded-2xl border border-slate-200 bg-white py-2.5 pr-4 pl-10 text-sm text-slate-900 shadow-xs outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
            >
        </div>
        <div class="flex gap-2">
            <button
                type="submit"
                class="cursor-pointer rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50"
            >
                Search
            </button>
            @if ($search !== '')
                <a
                    href="{{ route('admin.clients.index') }}"
                    class="inline-flex items-center rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-slate-50 hover:text-slate-700"
                >
                    Clear
                </a>
            @endif
        </div>
    </form>

    {{-- Clients Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-[0_8px_30px_rgba(15,23,42,0.05)]">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200/80 text-left text-sm">
                <thead class="bg-slate-50/80 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                    <tr>
                        <th scope="col" class="px-6 py-4">Client ID</th>
                        <th scope="col" class="px-6 py-4">Full name</th>
                        <th scope="col" class="px-6 py-4">Programme</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($clients as $client)
                        <tr class="transition-colors hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center rounded-xl bg-violet-50 px-2.5 py-1 font-mono text-xs font-semibold text-violet-700">
                                    {{ $client->client_code }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ $client->full_name }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                @if ($client->programme === 'aesthetic')
                                    <span class="inline-flex items-center rounded-xl bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                        {{ $client->programmeLabel() }}
                                    </span>
                                @elseif ($client->programme === 'hourglass')
                                    <span class="inline-flex items-center rounded-xl bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700">
                                        {{ $client->programmeLabel() }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">Not assigned</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <button
                                        type="button"
                                        data-edit-url="{{ route('admin.clients.update', $client) }}"
                                        data-edit-code="{{ $client->client_code }}"
                                        data-edit-name="{{ $client->full_name }}"
                                        data-edit-programme="{{ $client->programme ?? '' }}"
                                        class="open-edit-modal cursor-pointer rounded-xl px-3 py-1.5 text-xs font-medium text-violet-600 transition hover:bg-violet-50 hover:text-violet-700"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        data-delete-url="{{ route('admin.clients.destroy', $client) }}"
                                        data-delete-name="{{ $client->full_name }} ({{ $client->client_code }})"
                                        class="open-delete-modal cursor-pointer rounded-xl px-3 py-1.5 text-xs font-medium text-rose-600 transition hover:bg-rose-50 hover:text-rose-700"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-500">
                                @if ($search !== '')
                                    No clients matched "{{ $search }}".
                                @else
                                    No clients yet. Click <strong>Add client</strong> to create your first client.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Add Client Modal --}}
    <div
        id="add-client-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="add-client-title"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs"
    >
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl sm:p-7">
            <div class="flex items-center justify-between">
                <h2 id="add-client-title" class="font-sans text-lg font-semibold text-slate-900">
                    Add New Client
                </h2>
                <button
                    type="button"
                    id="close-add-client-modal"
                    aria-label="Close modal"
                    class="rounded-xl p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.clients.store') }}" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="full_name" class="block text-sm font-medium text-slate-700">
                        Full name
                    </label>
                    <input
                        id="full_name"
                        name="full_name"
                        type="text"
                        required
                        maxlength="255"
                        placeholder="e.g. Kasun Perera"
                        class="mt-1.5 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-xs outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                    >
                </div>

                <div>
                    <label for="programme" class="block text-sm font-medium text-slate-700">
                        Programme
                    </label>
                    <select
                        id="programme"
                        name="programme"
                        required
                        class="mt-1.5 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-xs outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                    >
                        <option value="">Choose a programme...</option>
                        @foreach ($programmes as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3">
                    <button
                        type="button"
                        id="cancel-add-client-modal"
                        class="cursor-pointer rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="cursor-pointer rounded-2xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:from-violet-700 hover:to-blue-700"
                    >
                        Save client
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Client Modal --}}
    <div
        id="edit-client-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="edit-client-title"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs"
    >
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl sm:p-7">
            <div class="flex items-center justify-between">
                <h2 id="edit-client-title" class="font-sans text-lg font-semibold text-slate-900">
                    Edit Client
                </h2>
                <button
                    type="button"
                    id="close-edit-client-modal"
                    aria-label="Close modal"
                    class="rounded-xl p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="edit-client-form" method="POST" action="" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_client_code" class="block text-sm font-medium text-slate-700">
                        Client ID
                    </label>
                    <input
                        id="edit_client_code"
                        type="text"
                        readonly
                        disabled
                        class="mt-1.5 block w-full cursor-not-allowed rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 font-mono text-sm text-slate-500"
                    >
                </div>

                <div>
                    <label for="edit_full_name" class="block text-sm font-medium text-slate-700">
                        Full name
                    </label>
                    <input
                        id="edit_full_name"
                        name="full_name"
                        type="text"
                        required
                        maxlength="255"
                        class="mt-1.5 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-xs outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                    >
                </div>

                <div>
                    <label for="edit_programme" class="block text-sm font-medium text-slate-700">
                        Programme
                    </label>
                    <select
                        id="edit_programme"
                        name="programme"
                        required
                        class="mt-1.5 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-xs outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                    >
                        <option value="">Choose a programme...</option>
                        @foreach ($programmes as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3">
                    <button
                        type="button"
                        id="cancel-edit-client-modal"
                        class="cursor-pointer rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="cursor-pointer rounded-2xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:from-violet-700 hover:to-blue-700"
                    >
                        Save changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div
        id="delete-client-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-client-title"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs"
    >
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl sm:p-7">
            <div class="flex items-start gap-3.5">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-rose-100 text-rose-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </span>
                <div>
                    <h2 id="delete-client-title" class="font-sans text-lg font-semibold text-slate-900">
                        Delete Client
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Delete this client? All records on the website about this client will be deleted. This cannot be undone.
                    </p>
                    <p id="delete-client-target" class="mt-2 text-xs font-medium text-slate-500"></p>
                </div>
            </div>

            <form id="delete-client-form" method="POST" action="" class="mt-6 flex items-center justify-end gap-3">
                @csrf
                @method('DELETE')
                <button
                    type="button"
                    id="cancel-delete-client-modal"
                    class="cursor-pointer rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="cursor-pointer rounded-2xl bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700"
                >
                    Delete
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var addModal = document.getElementById('add-client-modal');
        var openAddBtn = document.getElementById('open-add-client-modal');
        var closeAddBtn = document.getElementById('close-add-client-modal');
        var cancelAddBtn = document.getElementById('cancel-add-client-modal');
        var fullNameInput = document.getElementById('full_name');

        function toggleModal(modal, show) {
            if (!modal) return;
            modal.classList.toggle('hidden', !show);
            modal.classList.toggle('flex', show);
            document.body.style.overflow = show ? 'hidden' : '';
        }

        if (openAddBtn && addModal) {
            openAddBtn.addEventListener('click', function () {
                toggleModal(addModal, true);
                if (fullNameInput) fullNameInput.focus();
            });
            if (closeAddBtn) closeAddBtn.addEventListener('click', function () { toggleModal(addModal, false); });
            if (cancelAddBtn) cancelAddBtn.addEventListener('click', function () { toggleModal(addModal, false); });
            addModal.addEventListener('click', function (e) {
                if (e.target === addModal) toggleModal(addModal, false);
            });
        }

        var editModal = document.getElementById('edit-client-modal');
        var editForm = document.getElementById('edit-client-form');
        var editCodeInput = document.getElementById('edit_client_code');
        var editNameInput = document.getElementById('edit_full_name');
        var editProgrammeSelect = document.getElementById('edit_programme');
        var closeEditBtn = document.getElementById('close-edit-client-modal');
        var cancelEditBtn = document.getElementById('cancel-edit-client-modal');

        document.querySelectorAll('.open-edit-modal').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!editModal || !editForm) return;
                editForm.setAttribute('action', btn.getAttribute('data-edit-url') || '');
                if (editCodeInput) editCodeInput.value = btn.getAttribute('data-edit-code') || '';
                if (editNameInput) editNameInput.value = btn.getAttribute('data-edit-name') || '';
                if (editProgrammeSelect) editProgrammeSelect.value = btn.getAttribute('data-edit-programme') || '';
                toggleModal(editModal, true);
                if (editNameInput) editNameInput.focus();
            });
        });

        if (closeEditBtn && editModal) {
            closeEditBtn.addEventListener('click', function () { toggleModal(editModal, false); });
        }
        if (cancelEditBtn && editModal) {
            cancelEditBtn.addEventListener('click', function () { toggleModal(editModal, false); });
            editModal.addEventListener('click', function (e) {
                if (e.target === editModal) toggleModal(editModal, false);
            });
        }

        var deleteModal = document.getElementById('delete-client-modal');
        var deleteForm = document.getElementById('delete-client-form');
        var deleteTarget = document.getElementById('delete-client-target');
        var cancelDeleteBtn = document.getElementById('cancel-delete-client-modal');

        document.querySelectorAll('.open-delete-modal').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!deleteModal || !deleteForm) return;
                deleteForm.setAttribute('action', btn.getAttribute('data-delete-url') || '');
                if (deleteTarget) {
                    deleteTarget.textContent = btn.getAttribute('data-delete-name') || '';
                }
                toggleModal(deleteModal, true);
            });
        });

        if (cancelDeleteBtn && deleteModal) {
            cancelDeleteBtn.addEventListener('click', function () { toggleModal(deleteModal, false); });
            deleteModal.addEventListener('click', function (e) {
                if (e.target === deleteModal) toggleModal(deleteModal, false);
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                toggleModal(addModal, false);
                toggleModal(editModal, false);
                toggleModal(deleteModal, false);
            }
        });
    })();
</script>
@endpush
