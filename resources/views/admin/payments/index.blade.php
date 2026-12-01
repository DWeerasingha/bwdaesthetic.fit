@extends('layouts.admin')

@section('title', 'Client Payments')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-sans text-2xl font-semibold tracking-tight text-slate-900">Client Payments</h1>
            <p class="mt-1 text-sm text-slate-500">
                Track new registrations, monthly renewals, and ended coaching plans.
            </p>
        </div>

        <button
            type="button"
            id="open-add-payment-modal"
            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-[0_8px_20px_rgba(109,40,217,0.22)] transition hover:from-violet-700 hover:to-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Add payment</span>
        </button>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="space-y-10">
        {{-- SECTION 1: New Registered --}}
        <section aria-labelledby="new-registered-heading">
            <div class="mb-4 flex items-center gap-3">
                <h2 id="new-registered-heading" class="font-sans text-lg font-semibold text-slate-900">
                    New Registered
                </h2>
                <span class="inline-flex items-center rounded-full bg-violet-100 px-2.5 py-0.5 text-xs font-semibold text-violet-700">
                    {{ $newRegistered->count() }}
                </span>
            </div>

            @if ($newRegistered->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 px-6 py-8 text-center text-sm text-slate-500">
                    No new registered clients waiting for onboarding.
                </div>
            @else
                <div class="grid grid-cols-1 items-stretch gap-4 md:grid-cols-2">
                    @foreach ($newRegistered as $item)
                        @php
                            $client = $item->client;
                            $payment = $item->payment;
                        @endphp
                        <article class="flex h-full flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-[0_6px_24px_rgba(15,23,42,0.05)]">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="inline-flex items-center rounded-xl bg-violet-50 px-2.5 py-1 font-mono text-xs font-semibold text-violet-700">
                                        {{ $client->client_code }}
                                    </span>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex items-center rounded-xl bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                            Paid
                                        </span>
                                        <span class="inline-flex items-center rounded-xl px-2.5 py-0.5 text-xs font-semibold {{ $payment->method === 'paypal' ? 'bg-blue-100 text-blue-700' : 'bg-violet-100 text-violet-700' }}">
                                            {{ $payment->methodLabel() }}
                                        </span>
                                    </div>
                                </div>

                                <h3 class="mt-3 font-sans text-base font-semibold text-slate-900">
                                    {{ $client->full_name }}
                                </h3>
                                <p class="mt-0.5 text-xs font-medium text-slate-500">
                                    {{ $client->programmeLabel() ?? 'No programme' }}
                                </p>

                                <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2 border-t border-slate-100 pt-3 text-xs">
                                    <div>
                                        <dt class="text-slate-400">Amount</dt>
                                        <dd class="font-semibold text-slate-800">LKR {{ number_format((float) $payment->amount, 2) }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-400">Paid on</dt>
                                        <dd class="font-medium text-slate-800">{{ $payment->paid_on->format('M j, Y') }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-400">Reference</dt>
                                        <dd class="font-mono text-slate-700">{{ $payment->reference_number ?: '—' }}</dd>
                                    </div>
                                    @if ($payment->bank_name)
                                        <div>
                                            <dt class="text-slate-400">Bank</dt>
                                            <dd class="text-slate-700">{{ $payment->bank_name }}</dd>
                                        </div>
                                    @endif
                                </dl>
                            </div>

                            <div class="mt-5 flex justify-end">
                                <button
                                    type="button"
                                    data-register-url="{{ route('admin.payments.register', $client) }}"
                                    data-register-name="{{ $client->full_name }} ({{ $client->client_code }})"
                                    class="open-register-modal cursor-pointer rounded-2xl bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:from-violet-700 hover:to-blue-700"
                                >
                                    Register
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- SECTION 2: Renewed --}}
        <section aria-labelledby="renewed-heading">
            <div class="mb-4 flex items-center gap-3">
                <h2 id="renewed-heading" class="font-sans text-lg font-semibold text-slate-900">
                    Renewed
                </h2>
                <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-700">
                    {{ $renewed->count() }}
                </span>
            </div>

            @if ($renewed->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 px-6 py-8 text-center text-sm text-slate-500">
                    No renewed payments waiting for a plan update.
                </div>
            @else
                <div class="grid grid-cols-1 items-stretch gap-4 md:grid-cols-2">
                    @foreach ($renewed as $payment)
                        @php
                            $client = $payment->client;
                        @endphp
                        <article class="flex h-full flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-[0_6px_24px_rgba(15,23,42,0.05)]">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center rounded-xl bg-violet-50 px-2.5 py-1 font-mono text-xs font-semibold text-violet-700">
                                            {{ $client->client_code }}
                                        </span>
                                        <span class="inline-flex items-center rounded-xl bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">
                                            Month {{ $payment->month_number }}
                                        </span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex items-center rounded-xl bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                            Paid
                                        </span>
                                        <span class="inline-flex items-center rounded-xl px-2.5 py-0.5 text-xs font-semibold {{ $payment->method === 'paypal' ? 'bg-blue-100 text-blue-700' : 'bg-violet-100 text-violet-700' }}">
                                            {{ $payment->methodLabel() }}
                                        </span>
                                    </div>
                                </div>

                                <h3 class="mt-3 font-sans text-base font-semibold text-slate-900">
                                    {{ $client->full_name }}
                                </h3>
                                <p class="mt-0.5 text-xs font-medium text-slate-500">
                                    {{ $client->programmeLabel() ?? 'No programme' }}
                                </p>

                                <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2 border-t border-slate-100 pt-3 text-xs">
                                    <div>
                                        <dt class="text-slate-400">Amount</dt>
                                        <dd class="font-semibold text-slate-800">LKR {{ number_format((float) $payment->amount, 2) }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-400">Paid on</dt>
                                        <dd class="font-medium text-slate-800">{{ $payment->paid_on->format('M j, Y') }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-400">Reference</dt>
                                        <dd class="font-mono text-slate-700">{{ $payment->reference_number ?: '—' }}</dd>
                                    </div>
                                    @if ($payment->bank_name)
                                        <div>
                                            <dt class="text-slate-400">Bank</dt>
                                            <dd class="text-slate-700">{{ $payment->bank_name }}</dd>
                                        </div>
                                    @endif
                                </dl>
                            </div>

                            <form method="POST" action="{{ route('admin.payments.plan-sent', $payment) }}" class="mt-5 flex justify-end">
                                @csrf
                                <button
                                    type="submit"
                                    class="cursor-pointer rounded-2xl bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:from-violet-700 hover:to-blue-700"
                                >
                                    Plan Sent
                                </button>
                            </form>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- SECTION 3: Current Plan Ended --}}
        <section aria-labelledby="plan-ended-heading">
            <div class="mb-4 flex items-center gap-3">
                <h2 id="plan-ended-heading" class="font-sans text-lg font-semibold text-slate-900">
                    Current Plan Ended
                </h2>
                <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700">
                    {{ $planEnded->count() }}
                </span>
            </div>

            @if ($planEnded->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 px-6 py-8 text-center text-sm text-slate-500">
                    No clients with an ended coaching plan right now.
                </div>
            @else
                <div class="grid grid-cols-1 items-stretch gap-4 md:grid-cols-2">
                    @foreach ($planEnded as $item)
                        @php
                            $client = $item->client;
                            $endDate = $item->end_date;
                            $overThreeMonths = $item->over_three_months;
                        @endphp
                        <article class="flex h-full flex-col justify-between rounded-2xl border p-5 shadow-[0_6px_24px_rgba(15,23,42,0.05)] transition-opacity {{ $overThreeMonths ? 'border-rose-400 bg-rose-50/30 ring-1 ring-rose-200' : 'border-slate-200/80 bg-white' }} {{ $client->ended_noted ? 'opacity-55' : '' }}">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center rounded-xl bg-violet-50 px-2.5 py-1 font-mono text-xs font-semibold text-violet-700">
                                            {{ $client->client_code }}
                                        </span>
                                        <span class="inline-flex items-center rounded-xl bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                            Month {{ $client->current_month }}
                                        </span>
                                    </div>

                                    @if ($overThreeMonths)
                                        <span class="inline-flex items-center rounded-xl bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700">
                                            No response for 3+ months
                                        </span>
                                    @endif
                                </div>

                                <h3 class="mt-3 font-sans text-base font-semibold text-slate-900">
                                    {{ $client->full_name }}
                                </h3>
                                <p class="mt-0.5 text-xs font-medium text-slate-500">
                                    {{ $client->programmeLabel() ?? 'No programme' }}
                                </p>

                                <p class="mt-3 text-xs font-medium {{ $overThreeMonths ? 'text-rose-700' : 'text-slate-600' }}">
                                    Plan ended on {{ $endDate->format('M j, Y') }}
                                </p>
                            </div>

                            <div class="mt-5 flex items-center justify-end gap-2">
                                <form method="POST" action="{{ route('admin.payments.ended-noted', $client) }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        title="{{ $client->ended_noted ? 'Noted' : 'Mark as noted' }}"
                                        aria-label="Mark {{ $client->client_code }} plan ended as noted"
                                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border px-3 py-1.5 text-xs font-medium transition {{ $client->ended_noted ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                        <span>{{ $client->ended_noted ? 'Noted' : 'Tick' }}</span>
                                    </button>
                                </form>

                                <button
                                    type="button"
                                    data-delete-url="{{ route('admin.clients.destroy', $client) }}"
                                    data-delete-name="{{ $client->full_name }} ({{ $client->client_code }})"
                                    class="open-delete-modal cursor-pointer rounded-xl px-3 py-1.5 text-xs font-medium text-rose-600 transition hover:bg-rose-50 hover:text-rose-700"
                                >
                                    Delete
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    {{-- Add Payment Modal --}}
    <div
        id="add-payment-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="add-payment-title"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs"
    >
        <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl sm:p-7">
            <div class="flex items-center justify-between">
                <h2 id="add-payment-title" class="font-sans text-lg font-semibold text-slate-900">
                    Add Payment
                </h2>
                <button
                    type="button"
                    id="close-add-payment-modal"
                    aria-label="Close modal"
                    class="rounded-xl p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.payments.store') }}" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="payment_client_search" class="block text-sm font-medium text-slate-700">
                        Client
                    </label>
                    <input
                        id="payment_client_search"
                        type="search"
                        placeholder="Filter clients by ID or name..."
                        class="mt-1.5 block w-full rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-2 text-sm text-slate-900 outline-none transition focus:border-violet-500 focus:bg-white focus:ring-2 focus:ring-violet-500/20"
                    >
                    <select
                        id="payment_client_id"
                        name="client_id"
                        required
                        class="mt-2 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-xs outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                    >
                        <option value="">Select a client...</option>
                        @foreach ($clientOptions as $opt)
                            <option
                                value="{{ $opt['id'] }}"
                                data-next-month="{{ $opt['next_month'] ?? '' }}"
                                data-search="{{ strtolower($opt['code'] . ' ' . $opt['name']) }}"
                                {{ (string) old('client_id') === (string) $opt['id'] ? 'selected' : '' }}
                            >
                                {{ $opt['code'] }} — {{ $opt['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="payment_month_number" class="block text-sm font-medium text-slate-700">
                            Next unpaid month (1–6)
                        </label>
                        <input
                            id="payment_month_number"
                            name="month_number"
                            type="number"
                            min="1"
                            max="6"
                            value="{{ old('month_number', 1) }}"
                            readonly
                            required
                            class="mt-1.5 block w-full cursor-not-allowed rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-medium text-slate-700 shadow-xs outline-none"
                        >
                        <p id="payment_month_hint" class="mt-1 hidden text-xs text-rose-600">
                            All 6 months are already paid for this client.
                        </p>
                    </div>

                    <div>
                        <label for="payment_method" class="block text-sm font-medium text-slate-700">
                            Method
                        </label>
                        <select
                            id="payment_method"
                            name="method"
                            required
                            class="mt-1.5 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-xs outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                            @foreach ($methods as $key => $label)
                                <option value="{{ $key }}" {{ old('method', 'bank_transfer') === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="payment_reference_number" class="block text-sm font-medium text-slate-700">
                            Reference number <span id="ref-required-badge" class="text-xs text-rose-600">*</span>
                        </label>
                        <input
                            id="payment_reference_number"
                            name="reference_number"
                            type="text"
                            value="{{ old('reference_number') }}"
                            placeholder="Required for bank transfer"
                            class="mt-1.5 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-xs outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>

                    <div>
                        <label for="payment_amount" class="block text-sm font-medium text-slate-700">
                            Amount (LKR)
                        </label>
                        <input
                            id="payment_amount"
                            name="amount"
                            type="number"
                            step="0.01"
                            min="0.01"
                            value="{{ old('amount') }}"
                            required
                            placeholder="LKR 0.00"
                            class="mt-1.5 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-xs outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="payment_bank_name" class="block text-sm font-medium text-slate-700">
                            Bank name <span class="text-xs text-slate-400">(optional)</span>
                        </label>
                        <input
                            id="payment_bank_name"
                            name="bank_name"
                            type="text"
                            value="{{ old('bank_name') }}"
                            placeholder="e.g. Commercial Bank"
                            class="mt-1.5 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-xs outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>

                    <div>
                        <label for="payment_paid_on" class="block text-sm font-medium text-slate-700">
                            Date paid
                        </label>
                        <input
                            id="payment_paid_on"
                            name="paid_on"
                            type="date"
                            value="{{ old('paid_on', $today) }}"
                            required
                            class="mt-1.5 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-xs outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                        >
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3">
                    <button
                        type="button"
                        id="cancel-add-payment-modal"
                        class="cursor-pointer rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="cursor-pointer rounded-2xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:from-violet-700 hover:to-blue-700"
                    >
                        Save payment
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Register Client Modal --}}
    <div
        id="register-client-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="register-client-title"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs"
    >
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl sm:p-7">
            <div class="flex items-center justify-between">
                <h2 id="register-client-title" class="font-sans text-lg font-semibold text-slate-900">
                    Register Client
                </h2>
                <button
                    type="button"
                    id="close-register-client-modal"
                    aria-label="Close modal"
                    class="rounded-xl p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <p id="register-client-subtitle" class="mt-1 text-xs font-medium text-slate-500"></p>

            <form id="register-client-form" method="POST" action="" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="register_whatsapp_number" class="block text-sm font-medium text-slate-700">
                        WhatsApp number
                    </label>
                    <input
                        id="register_whatsapp_number"
                        name="whatsapp_number"
                        type="text"
                        required
                        maxlength="32"
                        placeholder="e.g. +94 77 123 4567"
                        class="mt-1.5 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-xs outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                    >
                </div>

                <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3 text-sm text-slate-700">
                    <input
                        type="checkbox"
                        name="hevy_added"
                        value="1"
                        class="h-4 w-4 rounded border-slate-300 text-violet-600 focus:ring-violet-500"
                    >
                    <span>Added to Hevy</span>
                </label>

                <div class="flex items-center justify-end gap-3 pt-3">
                    <button
                        type="button"
                        id="cancel-register-client-modal"
                        class="cursor-pointer rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="cursor-pointer rounded-2xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:from-violet-700 hover:to-blue-700"
                    >
                        Save &amp; Start Month 1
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
                <input type="hidden" name="redirect" value="payments">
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
        function toggleModal(modal, show) {
            if (!modal) return;
            modal.classList.toggle('hidden', !show);
            modal.classList.toggle('flex', show);
            document.body.style.overflow = show ? 'hidden' : '';
        }

        // Add Payment Modal
        var addModal = document.getElementById('add-payment-modal');
        var openAddBtn = document.getElementById('open-add-payment-modal');
        var closeAddBtn = document.getElementById('close-add-payment-modal');
        var cancelAddBtn = document.getElementById('cancel-add-payment-modal');
        var clientSearch = document.getElementById('payment_client_search');
        var clientSelect = document.getElementById('payment_client_id');
        var monthInput = document.getElementById('payment_month_number');
        var monthHint = document.getElementById('payment_month_hint');
        var methodSelect = document.getElementById('payment_method');
        var refInput = document.getElementById('payment_reference_number');
        var refBadge = document.getElementById('ref-required-badge');

        function syncMethodRequirement() {
            if (!methodSelect || !refInput) return;
            var isBank = methodSelect.value === 'bank_transfer';
            refInput.required = isBank;
            if (refBadge) refBadge.classList.toggle('hidden', !isBank);
            refInput.placeholder = isBank ? 'Required for bank transfer' : 'Optional for PayPal';
        }

        function syncNextMonth() {
            if (!clientSelect || !monthInput) return;
            var opt = clientSelect.options[clientSelect.selectedIndex];
            if (!opt || !opt.value) return;
            var nextMonth = opt.getAttribute('data-next-month');
            if (nextMonth) {
                monthInput.value = nextMonth;
                if (monthHint) monthHint.classList.add('hidden');
            } else {
                monthInput.value = 6;
                if (monthHint) monthHint.classList.remove('hidden');
            }
        }

        if (clientSearch && clientSelect) {
            clientSearch.addEventListener('input', function () {
                var q = clientSearch.value.trim().toLowerCase();
                Array.prototype.forEach.call(clientSelect.options, function (opt) {
                    if (!opt.value) return;
                    var text = opt.getAttribute('data-search') || '';
                    opt.hidden = q !== '' && text.indexOf(q) === -1;
                });
            });
        }

        if (clientSelect) clientSelect.addEventListener('change', syncNextMonth);
        if (methodSelect) {
            methodSelect.addEventListener('change', syncMethodRequirement);
            syncMethodRequirement();
        }

        if (openAddBtn && addModal) {
            openAddBtn.addEventListener('click', function () {
                toggleModal(addModal, true);
                if (clientSearch) clientSearch.focus();
            });
            if (closeAddBtn) closeAddBtn.addEventListener('click', function () { toggleModal(addModal, false); });
            if (cancelAddBtn) cancelAddBtn.addEventListener('click', function () { toggleModal(addModal, false); });
            addModal.addEventListener('click', function (e) {
                if (e.target === addModal) toggleModal(addModal, false);
            });
        }

        // Register Modal
        var regModal = document.getElementById('register-client-modal');
        var regForm = document.getElementById('register-client-form');
        var regSubtitle = document.getElementById('register-client-subtitle');
        var regWhatsapp = document.getElementById('register_whatsapp_number');
        var closeRegBtn = document.getElementById('close-register-client-modal');
        var cancelRegBtn = document.getElementById('cancel-register-client-modal');

        document.querySelectorAll('.open-register-modal').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!regModal || !regForm) return;
                regForm.setAttribute('action', btn.getAttribute('data-register-url') || '');
                if (regSubtitle) regSubtitle.textContent = btn.getAttribute('data-register-name') || '';
                toggleModal(regModal, true);
                if (regWhatsapp) regWhatsapp.focus();
            });
        });

        if (closeRegBtn && regModal) closeRegBtn.addEventListener('click', function () { toggleModal(regModal, false); });
        if (cancelRegBtn && regModal) {
            cancelRegBtn.addEventListener('click', function () { toggleModal(regModal, false); });
            regModal.addEventListener('click', function (e) {
                if (e.target === regModal) toggleModal(regModal, false);
            });
        }

        // Delete Modal
        var deleteModal = document.getElementById('delete-client-modal');
        var deleteForm = document.getElementById('delete-client-form');
        var deleteTarget = document.getElementById('delete-client-target');
        var cancelDeleteBtn = document.getElementById('cancel-delete-client-modal');

        document.querySelectorAll('.open-delete-modal').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!deleteModal || !deleteForm) return;
                deleteForm.setAttribute('action', btn.getAttribute('data-delete-url') || '');
                if (deleteTarget) deleteTarget.textContent = btn.getAttribute('data-delete-name') || '';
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
                toggleModal(regModal, false);
                toggleModal(deleteModal, false);
            }
        });
    })();
</script>
@endpush
