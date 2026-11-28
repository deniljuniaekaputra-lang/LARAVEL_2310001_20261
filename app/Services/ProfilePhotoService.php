<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ProfilePhotoService
{
    /**
     * Process and save profile photo
     * 
     * @param UploadedFile $file
     * @param string|null $oldPhotoPath
     * @return string
     */
    public function processAndSave(UploadedFile $file, ?string $oldPhotoPath = null): string
    {
        // Check if GD library is available
        if (!extension_loaded('gd')) {
            throw new \Exception('GD library tidak tersedia. Silakan install PHP GD extension.');
        }

        // Delete old photo if exists
        if ($oldPhotoPath && Storage::disk('public')->exists($oldPhotoPath)) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        // Create image from uploaded file
        $imageType = exif_imagetype($file->getRealPath());
        
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $sourceImage = imagecreatefromjpeg($file->getRealPath());
                break;
            case IMAGETYPE_PNG:
                $sourceImage = imagecreatefrompng($file->getRealPath());
                break;
            case IMAGETYPE_WEBP:
                $sourceImage = imagecreatefromwebp($file->getRealPath());
                break;
            default:
                throw new \Exception('Unsupported image type');
        }

        if (!$sourceImage) {
            throw new \Exception('Gagal memproses gambar. File mungkin corrupt.');
        }

        // Get original dimensions
        $originalWidth = imagesx($sourceImage);
        $originalHeight = imagesy($sourceImage);

        // Calculate crop dimensions (1:1 aspect ratio, center crop)
        $cropSize = min($originalWidth, $originalHeight);
        $cropX = ($originalWidth - $cropSize) / 2;
        $cropY = ($originalHeight - $cropSize) / 2;

        // Create 512x512 image
        $targetSize = 512;
        $targetImage = imagecreatetruecolor($targetSize, $targetSize);

        // Preserve transparency for PNG/WebP
        imagealphablending($targetImage, false);
        imagesavealpha($targetImage, true);

        // Crop and resize
        imagecopyresampled(
            $targetImage,
            $sourceImage,
            0, 0,
            $cropX, $cropY,
            $targetSize, $targetSize,
            $cropSize, $cropSize
        );

        // Generate unique filename
        $filename = 'profiles/' . uniqid() . '_' . time() . '.webp';
        $fullPath = storage_path('app/public/' . $filename);

        // Ensure directory exists
        $directory = dirname($fullPath);
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        // Save as WebP with 80% quality
        imagewebp($targetImage, $fullPath, 80);

        // Free memory
        imagedestroy($sourceImage);
        imagedestroy($targetImage);

        return $filename;
    }
}
