<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    private const TARGET_WIDTH = 819;
    private const TARGET_HEIGHT = 1024;
    private const FILENAME = 'profile.webp';

    public static function publicPhotoUrl(): ?string
    {
        $disk = Storage::disk(config('admin.profile_disk'));
        $relativePath = self::profileRelativePath();

        if (! $disk->exists($relativePath)) {
            return null;
        }

        return $disk->url($relativePath).'?v='.$disk->lastModified($relativePath);
    }

    public function show(): View
    {
        $relativePath = self::profileRelativePath();

        return view('admin.profile', [
            'profileUrl' => self::publicPhotoUrl(),
            'storagePath' => $relativePath,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'photo.max' => 'The profile picture must not be larger than 5 MB.',
            'photo.mimes' => 'Please upload a JPG, PNG, or WebP image.',
        ]);

        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            return back()->withErrors([
                'photo' => 'Server image processing (PHP GD with WebP support) is not enabled.',
            ]);
        }

        $uploadedFile = $request->file('photo');
        $rawBytes = file_get_contents($uploadedFile->getRealPath());
        $source = $rawBytes !== false ? @imagecreatefromstring($rawBytes) : false;

        if (! $source) {
            return back()->withErrors([
                'photo' => 'Could not read the uploaded image. Please try another file.',
            ]);
        }

        $webpBytes = $this->resizeCoverToWebp($source, self::TARGET_WIDTH, self::TARGET_HEIGHT);
        imagedestroy($source);

        if ($webpBytes === null) {
            return back()->withErrors([
                'photo' => 'Failed to convert the image to WebP format.',
            ]);
        }

        Storage::disk(config('admin.profile_disk'))->put(
            self::profileRelativePath(),
            $webpBytes,
            'public'
        );

        return redirect()
            ->route('admin.profile')
            ->with('status', 'Profile picture updated and saved as WebP (819 x 1024 px).');
    }

    private static function profileRelativePath(): string
    {
        $dir = trim((string) config('admin.profile_path'), '/');

        return $dir !== '' ? $dir.'/'.self::FILENAME : self::FILENAME;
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
            // Source is wider: crop horizontally
            $cropHeight = $srcHeight;
            $cropWidth = (int) round($srcHeight * $targetAspect);
            $cropX = (int) floor(($srcWidth - $cropWidth) / 2);
            $cropY = 0;
        } else {
            // Source is taller: crop vertically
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
