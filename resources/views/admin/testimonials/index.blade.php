@extends('layouts.admin')

@section('title', 'Testimonials')

@section('content')
    <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="font-sans text-2xl font-semibold tracking-tight text-slate-900">Testimonials</h1>
                <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700">
                    {{ $testimonials->count() }}
                </span>
            </div>
            <p class="mt-1 text-sm text-slate-500">
                Upload and order client transformation images shown on the About page.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Upload Card --}}
    <div class="mb-8 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-[0_8px_30px_rgba(15,23,42,0.05)] sm:p-7">
        <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="font-sans text-base font-semibold text-slate-900">Upload Testimonial Images</h2>
                <span class="text-xs font-medium text-violet-700">Recommended size: 1600 &times; 900 (16:9)</span>
            </div>

            <label
                for="testimonial_photos"
                class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 px-6 py-8 text-center transition hover:border-violet-400 hover:bg-violet-50/30"
            >
                <svg class="mb-2 h-8 w-8 text-violet-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                </svg>
                <span id="testimonial-files-label" class="text-sm font-medium text-slate-700">
                    Click to select one or more images
                </span>
                <span class="mt-1 text-xs text-slate-400">
                    JPG, PNG, or WebP &middot; max 5 MB each &middot; auto-cropped to 1600 &times; 900 WebP
                </span>
                <input
                    id="testimonial_photos"
                    name="photos[]"
                    type="file"
                    multiple
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    required
                    class="sr-only"
                >
            </label>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <span class="text-xs text-slate-400">
                    Stored in: <code>public/{{ $storageDir }}</code>
                </span>
                <button
                    type="submit"
                    class="cursor-pointer rounded-2xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-[0_8px_20px_rgba(109,40,217,0.22)] transition hover:from-violet-700 hover:to-blue-700"
                >
                    Upload &amp; Save
                </button>
            </div>
        </form>
    </div>

    {{-- Uploaded Testimonials Grid (2 per row) --}}
    @if ($testimonials->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 px-6 py-12 text-center text-sm text-slate-500">
            No testimonial images uploaded yet. The About page will show the default static images until you upload here.
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            @foreach ($testimonials as $testimonial)
                <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-[0_8px_30px_rgba(15,23,42,0.05)]">
                    <div class="aspect-video w-full overflow-hidden bg-slate-100">
                        <img
                            src="{{ $testimonial->publicUrl() }}"
                            alt="{{ $testimonial->alt_text ?? 'Client transformation' }}"
                            width="1600"
                            height="900"
                            loading="lazy"
                            class="h-full w-full object-cover"
                        >
                    </div>

                    <div class="flex flex-1 flex-col justify-between gap-4 p-5">
                        <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" class="space-y-2">
                            @csrf
                            @method('PATCH')
                            <label for="alt_text_{{ $testimonial->id }}" class="block text-xs font-medium text-slate-600">
                                Alt text (accessibility description)
                            </label>
                            <div class="flex gap-2">
                                <input
                                    id="alt_text_{{ $testimonial->id }}"
                                    name="alt_text"
                                    type="text"
                                    maxlength="255"
                                    value="{{ $testimonial->alt_text }}"
                                    placeholder="e.g. Client transformation from 80kg to 67kg"
                                    class="block w-full rounded-2xl border border-slate-200 bg-white px-3.5 py-2 text-xs text-slate-900 outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                                >
                                <button
                                    type="submit"
                                    class="cursor-pointer rounded-2xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                                >
                                    Save
                                </button>
                            </div>
                        </form>

                        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('admin.testimonials.move-up', $testimonial) }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        @if ($loop->first) disabled @endif
                                        class="inline-flex cursor-pointer items-center gap-1 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40"
                                    >
                                        Move up
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.testimonials.move-down', $testimonial) }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        @if ($loop->last) disabled @endif
                                        class="inline-flex cursor-pointer items-center gap-1 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40"
                                    >
                                        Move down
                                    </button>
                                </form>
                            </div>

                            <button
                                type="button"
                                data-delete-url="{{ route('admin.testimonials.destroy', $testimonial) }}"
                                class="open-delete-testimonial cursor-pointer rounded-xl px-3 py-1.5 text-xs font-medium text-rose-600 transition hover:bg-rose-50 hover:text-rose-700"
                            >
                                Delete
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    <div
        id="delete-testimonial-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-testimonial-title"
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
                    <h2 id="delete-testimonial-title" class="font-sans text-lg font-semibold text-slate-900">
                        Delete Testimonial
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Delete this testimonial image? It will disappear from the About page.
                    </p>
                </div>
            </div>

            <form id="delete-testimonial-form" method="POST" action="" class="mt-6 flex items-center justify-end gap-3">
                @csrf
                @method('DELETE')
                <button
                    type="button"
                    id="cancel-delete-testimonial-modal"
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
        var input = document.getElementById('testimonial_photos');
        var label = document.getElementById('testimonial-files-label');
        if (input && label) {
            input.addEventListener('change', function () {
                var count = input.files ? input.files.length : 0;
                if (count === 1) {
                    label.textContent = input.files[0].name;
                } else if (count > 1) {
                    label.textContent = count + ' images selected';
                }
            });
        }

        var modal = document.getElementById('delete-testimonial-modal');
        var form = document.getElementById('delete-testimonial-form');
        var cancelBtn = document.getElementById('cancel-delete-testimonial-modal');

        function toggleModal(show) {
            if (!modal) return;
            modal.classList.toggle('hidden', !show);
            modal.classList.toggle('flex', show);
            document.body.style.overflow = show ? 'hidden' : '';
        }

        document.querySelectorAll('.open-delete-testimonial').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!form) return;
                form.setAttribute('action', btn.getAttribute('data-delete-url') || '');
                toggleModal(true);
            });
        });

        if (cancelBtn) cancelBtn.addEventListener('click', function () { toggleModal(false); });
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) toggleModal(false);
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') toggleModal(false);
        });
    })();
</script>
@endpush
