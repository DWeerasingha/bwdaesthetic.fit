<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    private const TARGET_WIDTH = 1600;
    private const TARGET_HEIGHT = 900;

    public function index(): View
    {
        $testimonials = Testimonial::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'storageDir' => trim((string) config('admin.testimonials_path', 'testimonials'), '/'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'photos.required' => 'Please select at least one testimonial image.',
            'photos.*.mimes' => 'Each image must be a JPG, PNG, or WebP file.',
            'photos.*.max' => 'Each testimonial image must not be larger than 5 MB.',
        ]);

        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            return back()->withErrors([
                'photos' => 'Server image processing (PHP GD with WebP support) is not enabled.',
            ]);
        }

        $disk = Storage::disk(config('admin.profile_disk', 'public'));
        $dir = trim((string) config('admin.testimonials_path', 'testimonials'), '/');
        $nextOrder = ((int) Testimonial::max('sort_order')) + 1;
        $uploadedCount = 0;

        foreach ($request->file('photos', []) as $file) {
            $rawBytes = file_get_contents($file->getRealPath());
            $source = $rawBytes !== false ? @imagecreatefromstring($rawBytes) : false;

            if (! $source) {
                return back()->withErrors([
                    'photos' => 'Could not read one of the uploaded images. Please try another file.',
                ]);
            }

            $webpBytes = $this->resizeCoverToWebp($source, self::TARGET_WIDTH, self::TARGET_HEIGHT);
            imagedestroy($source);

            if ($webpBytes === null) {
                return back()->withErrors([
                    'photos' => 'Failed to convert one of the images to WebP format.',
                ]);
            }

            $filename = Str::uuid()->toString().'.webp';
            $relativePath = $dir !== '' ? $dir.'/'.$filename : $filename;

            $disk->put($relativePath, $webpBytes, 'public');

            Testimonial::create([
                'image_path' => $relativePath,
                'alt_text' => null,
                'sort_order' => $nextOrder++,
            ]);

            $uploadedCount++;
        }

        $label = $uploadedCount === 1 ? '1 testimonial image' : "{$uploadedCount} testimonial images";

        return redirect()
            ->route('admin.testimonials')
            ->with('status', "{$label} uploaded and saved as WebP (1600 x 900).");
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $testimonial->update([
            'alt_text' => isset($validated['alt_text']) && trim($validated['alt_text']) !== ''
                ? trim($validated['alt_text'])
                : null,
        ]);

        return redirect()
            ->route('admin.testimonials')
            ->with('status', 'Testimonial description updated.');
    }

    public function moveUp(Testimonial $testimonial): RedirectResponse
    {
        $this->swapOrder($testimonial, -1);

        return redirect()->route('admin.testimonials');
    }

    public function moveDown(Testimonial $testimonial): RedirectResponse
    {
        $this->swapOrder($testimonial, 1);

        return redirect()->route('admin.testimonials');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $disk = Storage::disk(config('admin.profile_disk', 'public'));
        if ($testimonial->image_path && $disk->exists($testimonial->image_path)) {
            $disk->delete($testimonial->image_path);
        }

        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials')
            ->with('status', 'Testimonial image deleted.');
    }

    private function swapOrder(Testimonial $target, int $direction): void
    {
        $items = Testimonial::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        // Normalize sort_order 1..N first so swaps are always deterministic.
        foreach ($items as $index => $item) {
            $desired = $index + 1;
            if ((int) $item->sort_order !== $desired) {
                $item->update(['sort_order' => $desired]);
            }
        }

        $currentIndex = $items->search(fn (Testimonial $item) => $item->id === $target->id);
        if ($currentIndex === false) {
            return;
        }

        $swapIndex = $currentIndex + $direction;
        if ($swapIndex < 0 || $swapIndex >= $items->count()) {
            return;
        }

        $current = $items[$currentIndex];
        $neighbor = $items[$swapIndex];

        $tempOrder = $current->sort_order;
        $current->update(['sort_order' => $neighbor->sort_order]);
        $neighbor->update(['sort_order' => $tempOrder]);
    }

    private function resizeCoverToWebp(\GdImage $source, int $targetWidth, int $targetHeight): ?string
    {
        $srcWidth = imagesx($source);
        $srcHeight = imagesy($source);

        if ($srcWidth <= 0 || $srcHeight <= 0) {
            return null;
        }

        $srcAspect = $srcWidth / $srcHeight;
        $targetAspect = $targetWidth / $targetHeight;

        if ($srcAspect > $targetAspect) {
            $cropHeight = $srcHeight;
            $cropWidth = (int) round($srcHeight * $targetAspect);
            $cropX = (int) floor(($srcWidth - $cropWidth) / 2);
            $cropY = 0;
        } else {
            $cropWidth = $srcWidth;
            $cropHeight = (int) round($srcWidth / $targetAspect);
            $cropX = 0;
            $cropY = (int) floor(($srcHeight - $cropHeight) / 2);
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if (! $canvas) {
            return null;
        }

        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagealphablending($canvas, true);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            $cropX,
            $cropY,
            $targetWidth,
            $targetHeight,
            $cropWidth,
            $cropHeight
        );

        ob_start();
        $ok = imagewebp($canvas, null, 88);
        $output = ob_get_clean();
        imagedestroy($canvas);

        if (! $ok || $output === false) {
            return null;
        }

        return $output;
    }
}
