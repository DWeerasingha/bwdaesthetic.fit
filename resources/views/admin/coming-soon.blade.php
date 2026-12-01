@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white p-10 text-center shadow-[0_8px_30px_rgba(15,23,42,0.05)] sm:p-14">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-100 to-blue-100 text-violet-700">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
        </div>

        <h1 class="font-sans text-2xl font-semibold text-slate-900">{{ $title }}</h1>
        <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
            Coming soon. This section will be built in the next phase of the Build With Dulen admin panel.
        </p>
    </div>
@endsection
