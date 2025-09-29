<?php

namespace App\Services;

use App\Models\Image;
use App\Models\ImageVariant;
use Intervention\Image\Facades\Image as InterventionImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ImageProcessingService
{
    protected array $variants = [
        '256px' => 256,
        '512px' => 512,
        '1024px' => 1024,
    ];

    public function processImage(Image $image, string $tempFilePath): void
    {
        $originalVariant = $this->createVariant($image, $tempFilePath, 'original');
        
        foreach ($this->variants as $name => $size) {
            $this->createResizedVariant($image, $tempFilePath, $name, $size);
        }
        
        // Clean up temp file
        @unlink($tempFilePath);
    }

    protected function createVariant(Image $image, string $filePath, string $variantName): ImageVariant
    {
        $interventionImage = InterventionImage::make($filePath);
        
        $filename = $this->generateVariantFilename($image->filename, $variantName);
        $path = "images/{$image->id}/{$filename}";
        
        Storage::disk($image->disk)->put($path, $interventionImage->encode());
        
        return ImageVariant::create([
            'image_id' => $image->id,
            'variant_name' => $variantName,
            'filename' => $filename,
            'path' => $path,
            'width' => $interventionImage->width(),
            'height' => $interventionImage->height(),
            'file_size' => Storage::disk($image->disk)->size($path),
        ]);
    }

    protected function createResizedVariant(Image $image, string $filePath, string $variantName, int $maxSize): ImageVariant
    {
        $interventionImage = InterventionImage::make($filePath);
        
        // Resize maintaining aspect ratio
        $interventionImage->resize($maxSize, $maxSize, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        
        $filename = $this->generateVariantFilename($image->filename, $variantName);
        $path = "images/{$image->id}/{$filename}";
        
        Storage::disk($image->disk)->put($path, $interventionImage->encode());
        
        return ImageVariant::create([
            'image_id' => $image->id,
            'variant_name' => $variantName,
            'filename' => $filename,
            'path' => $path,
            'width' => $interventionImage->width(),
            'height' => $interventionImage->height(),
            'file_size' => Storage::disk($image->disk)->size($path),
        ]);
    }

    protected function generateVariantFilename(string $originalFilename, string $variantName): string
    {
        $extension = pathinfo($originalFilename, PATHINFO_EXTENSION);
        $filename = pathinfo($originalFilename, PATHINFO_FILENAME);
        
        if ($variantName === 'original') {
            return $originalFilename;
        }
        
        return "{$filename}_{$variantName}.{$extension}";
    }

    public function getVariantUrl(ImageVariant $variant): string
    {
        return Storage::disk($variant->image->disk)->url($variant->path);
    }

    public function getImageUrl(Image $image, string $variantName = 'original'): string
    {
        // Try to get the variant
        $variant = $image->getVariant($variantName);
        
        if ($variant) {
            return Storage::disk($image->disk)->url($variant->path);
        }
        
        // Fallback to original image
        return Storage::disk($image->disk)->url($image->path);
    }

}