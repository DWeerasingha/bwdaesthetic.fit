@extends('layouts.admin')

@section('title', 'My Profile')

@section('content')
    <div class="mb-8">
        <h1 class="font-sans text-2xl font-semibold tracking-tight text-slate-900">My Profile</h1>
        <p class="mt-1 text-sm text-slate-500">
            Upload and preview your coach profile picture. Saved as WebP (819 &times; 1024 px) on the public disk.
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-[0_8px_30px_rgba(15,23,42,0.05)] sm:p-8">
        <div class="grid gap-8 md:grid-cols-12 md:items-start">
            {{-- 4:5 Preview Frame --}}
            <div class="md:col-span-5">
                <p class="mb-3 text-xs font-semibold tracking-wider text-slate-500 uppercase">Preview (4:5)</p>
                <div class="aspect-[4/5] w-full max-w-[320px] overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 shadow-sm">
                    @if ($profileUrl)
                        <img
                            id="profile-preview-img"
                            src="{{ $profileUrl }}"
                            alt="Admin profile picture preview"
                            class="h-full w-full object-cover object-top"
                        >
                        <div id="profile-preview-empty" class="hidden h-full flex-col items-center justify-center p-6 text-center"></div>
                    @else
                        <img
                            id="profile-preview-img"
                            src=""
                            alt="Admin profile picture preview"
                            class="hidden h-full w-full object-cover object-top"
                        >
                        <div id="profile-preview-empty" class="flex h-full flex-col items-center justify-center p-6 text-center text-slate-400">
                            <svg class="mb-3 h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <p class="text-sm font-medium text-slate-600">No profile photo uploaded yet</p>
                            <p class="mt-1 text-xs text-slate-400">Recommended: 819 &times; 1024 px</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Upload Form --}}
            <div class="md:col-span-7">
                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label for="photo" class="block text-sm font-medium text-slate-700">
                            Choose a new photo
                        </label>
                        <p class="mt-1 text-xs text-slate-500">
                            Accepted formats: JPG, PNG, or WebP (max 5 MB). Recommended size: 819 &times; 1024 px.
                            Images are automatically cropped to 4:5 and converted to WebP.
                        </p>

                        <label
                            for="photo"
                            class="mt-4 flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 px-6 py-8 text-center transition hover:border-violet-400 hover:bg-violet-50/30"
                        >
                            <svg class="mb-2 h-8 w-8 text-violet-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                            </svg>
                            <span id="photo-filename" class="text-sm font-medium text-slate-700">
                                Click to select an image
                            </span>
                            <span class="mt-1 text-xs text-slate-400">JPG, PNG, WebP up to 5 MB</span>
                            <input
                                id="photo"
                                name="photo"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                required
                                class="sr-only"
                            >
                        </label>
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <button
                            type="submit"
                            class="cursor-pointer rounded-2xl bg-gradient-to-r from-violet-600 to-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-[0_8px_20px_rgba(109,40,217,0.22)] transition hover:from-violet-700 hover:to-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600"
                        >
                            Upload &amp; Save
                        </button>
                        <span class="text-xs text-slate-400">
                            Stored at: <code>public/{{ $storagePath }}</code>
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        var input = document.getElementById('photo');
        var previewImg = document.getElementById('profile-preview-img');
        var previewEmpty = document.getElementById('profile-preview-empty');
        var filenameEl = document.getElementById('photo-filename');

        if (!input || !previewImg) return;

        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file) return;

            if (filenameEl) {
                filenameEl.textContent = file.name;
            }

            var reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
                if (previewEmpty) previewEmpty.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    })();
</script>
@endpush
