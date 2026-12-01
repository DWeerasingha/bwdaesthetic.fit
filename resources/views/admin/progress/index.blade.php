@extends('layouts.admin')

@section('title', 'Clients in Progress')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="font-sans text-2xl font-semibold tracking-tight text-slate-900">Clients in Progress</h1>
                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                        {{ $items->count() }}
                    </span>
                </div>
                <p class="mt-1 text-sm text-slate-500">
                    Active coaching clients and their current month progress.
                </p>
            </div>
        </div>
    </div>

    {{-- Search Box --}}
    <form method="GET" action="{{ route('admin.progress') }}" class="mb-6 flex flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <svg class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Search by name or Client ID..."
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
                    href="{{ route('admin.progress') }}"
                    class="inline-flex items-center rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-slate-50 hover:text-slate-700"
                >
                    Clear
                </a>
            @endif
        </div>
    </form>

    @if ($items->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 px-6 py-12 text-center text-sm text-slate-500">
            @if ($search !== '')
                No clients in progress matched "{{ $search }}".
            @else
                No clients in progress yet.
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($items as $item)
                @php
                    $client = $item->client;
                    $month = max(0, min(6, (int) $client->current_month));
                    $percent = (int) round(($month / 6) * 100);
                @endphp
                <article class="flex h-full flex-col justify-between rounded-2xl border p-5 shadow-[0_6px_24px_rgba(15,23,42,0.05)] {{ $item->has_ended ? 'border-amber-300 bg-amber-50/30' : 'border-slate-200/80 bg-white' }}">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="inline-flex items-center rounded-xl bg-violet-50 px-2.5 py-1 font-mono text-xs font-semibold text-violet-700">
                                {{ $client->client_code }}
                            </span>

                            @if ($item->programme_complete)
                                <span class="inline-flex items-center rounded-xl bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                                    Programme complete
                                </span>
                            @elseif ($item->has_ended)
                                <span class="inline-flex items-center rounded-xl bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                                    Plan ended
                                </span>
                            @endif
                        </div>

                        <h2 class="mt-3 font-sans text-base font-semibold text-slate-900">
                            {{ $client->full_name }}
                        </h2>

                        <div class="mt-2">
                            @if ($client->programme === 'aesthetic')
                                <span class="inline-flex items-center rounded-xl bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-700">
                                    {{ $client->programmeLabel() }}
                                </span>
                            @elseif ($client->programme === 'hourglass')
                                <span class="inline-flex items-center rounded-xl bg-pink-100 px-2.5 py-0.5 text-xs font-medium text-pink-700">
                                    {{ $client->programmeLabel() }}
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-xl bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">
                                    No programme
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5">
                        <div class="mb-1.5 flex items-center justify-between text-xs">
                            <span class="font-medium text-slate-700">Month {{ $month }} of 6</span>
                            <span class="font-semibold text-slate-500">{{ $month }}/6</span>
                        </div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                            <div
                                class="h-full rounded-full bg-gradient-to-r from-violet-600 to-blue-600 transition-all duration-300"
                                style="width: {{ $percent }}%;"
                            ></div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
