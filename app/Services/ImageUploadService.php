<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    /**
     * Store uploaded image on the public disk, resizing and converting to WebP
     * when GD WebP support is available for faster page loads.
     */
    public function upload(UploadedFile $file, string $folder, int $maxWidth = 1600, int $quality = 82): string
    {
        $folder = trim($folder, '/');
        $mime = strtolower((string) $file->getMimeType());
        $convertible = in_array($mime, ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'], true);

        if ($convertible && extension_loaded('gd') && function_exists('imagewebp')) {
            $optimizedPath = $this->convertToWebp($file, $folder, $maxWidth, $quality);
            if ($optimizedPath !== null) {
                return $optimizedPath;
            }
        }

        return $file->store($folder, 'public');
    }

    /**
     * Safely delete an uploaded file from the public disk.
     * Never touches static assets in /img/ or external URLs.
     */
    public function deleteIfUploaded(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        $trimmed = trim($path);
        if (
            Str::startsWith($trimmed, ['http://', 'https://', '/img/', 'img/'])
        ) {
            return;
        }

        $diskPath = Str::startsWith($trimmed, '/storage/')
            ? Str::after($trimmed, '/storage/')
            : ltrim($trimmed, '/');

        if ($diskPath !== '' && Storage::disk('public')->exists($diskPath)) {
            Storage::disk('public')->delete($diskPath);
        }
    }

    private function convertToWebp(UploadedFile $file, string $folder, int $maxWidth, int $quality): ?string
    {
        $rawPath = $file->getRealPath();
        if (! $rawPath) {
            return null;
        }

        $contents = @file_get_contents($rawPath);
        if ($contents === false) {
            return null;
        }

        $source = @imagecreatefromstring($contents);
        if (! $source) {
            return null;
        }

        $width = imagesx($source);
        $height = imagesy($source);

        if ($width <= 0 || $height <= 0) {
            imagedestroy($source);
            return null;
        }

        $target = $source;
        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($height / $width) * $newWidth);
            $resized = imagecreatetruecolor($newWidth, $newHeight);

            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);

            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($source);
            $target = $resized;
        } else {
            imagealphablending($target, false);
            imagesavealpha($target, true);
        }

        ob_start();
        $encoded = @imagewebp($target, null, $quality);
        $webpData = ob_get_clean();
        imagedestroy($target);

        if (! $encoded || empty($webpData)) {
            return null;
        }

        $filename = $folder . '/' . Str::uuid()->toString() . '.webp';
        Storage::disk('public')->put($filename, $webpData);

        return $filename;
    }
}
