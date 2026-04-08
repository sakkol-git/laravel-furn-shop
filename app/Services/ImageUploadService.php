<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ImageUploadService
{
    protected string $imageDisk = 'public';
    protected string $imageDirectory = 'products';


        protected function handleImageUpload(array &$data): void
    {
        $file = $this->resolveUploadedImage($data);

        if (!$file instanceof UploadedFile) {
            return;
        }

        unset($data['image_file']);
        $data['image'] = $file->store($this->imageDirectory, $this->imageDisk);
    }

    protected function resolveUploadedImage(array $data): ?UploadedFile
    {
        foreach (['image_file', 'image'] as $key) {
            $file = $data[$key] ?? null;
            if ($file instanceof UploadedFile && $file->isValid()) {
                return $file;
            }
        }

        return null;
    }

    protected function deleteImage(?string $imagePath): void
    {
        if ($imagePath && Storage::disk($this->imageDisk)->exists($imagePath)) {
            Storage::disk($this->imageDisk)->delete($imagePath);
        }
    }
}
