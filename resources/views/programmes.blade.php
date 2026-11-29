@extends('layouts.app')

@section('title', 'Programmes for Men and Women | Build With Dulen')
@section('description', 'TODO: Choose between The Aesthetic Programme for men and The Hourglass Programme for women. Honest one-on-one online coaching with Dulen.')

@section('content')
    <section class="bg-white pt-10 pb-20 text-ink sm:pt-14 sm:pb-24">
        <div class="mx-auto w-full max-w-6xl px-6 sm:px-8">
            <h1 class="sr-only">Programmes</h1>

            <div class="flex flex-col gap-12 lg:gap-16">
                @foreach (config('programmes') as $programme)
                    <x-programme-card :programme="$programme" :eager="$loop->first" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
