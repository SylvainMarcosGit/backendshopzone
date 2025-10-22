<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class FileUploadService
{
    /**
     * Upload a single file.
     */
    public function uploadFile(UploadedFile $file, string $directory = 'uploads', array $options = []): string
    {
        $filename = $this->generateFilename($file);
        $path = $file->storeAs($directory, $filename, 'public');
        
        // Resize image if it's an image file
        if ($this->isImage($file) && isset($options['resize'])) {
            $this->resizeImage($path, $options['resize']);
        }
        
        return $path;
    }

    /**
     * Upload multiple files.
     */
    public function uploadFiles(array $files, string $directory = 'uploads', array $options = []): array
    {
        $paths = [];
        
        foreach ($files as $file) {
            $paths[] = $this->uploadFile($file, $directory, $options);
        }
        
        return $paths;
    }

    /**
     * Delete a file.
     */
    public function deleteFile(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        
        return false;
    }

    /**
     * Delete multiple files.
     */
    public function deleteFiles(array $paths): bool
    {
        $deleted = true;
        
        foreach ($paths as $path) {
            if (!$this->deleteFile($path)) {
                $deleted = false;
            }
        }
        
        return $deleted;
    }

    /**
     * Generate a unique filename.
     */
    private function generateFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slug = Str::slug($name);
        
        return $slug . '_' . time() . '_' . Str::random(8) . '.' . $extension;
    }

    /**
     * Check if file is an image.
     */
    private function isImage(UploadedFile $file): bool
    {
        return in_array($file->getMimeType(), [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml'
        ]);
    }

    /**
     * Resize image.
     */
    private function resizeImage(string $path, array $sizes): void
    {
        $fullPath = Storage::disk('public')->path($path);
        
        foreach ($sizes as $size) {
            $width = $size['width'] ?? null;
            $height = $size['height'] ?? null;
            $suffix = $size['suffix'] ?? '';
            
            $image = Image::make($fullPath);
            
            if ($width && $height) {
                $image->fit($width, $height);
            } elseif ($width) {
                $image->resize($width, null, function ($constraint) {
                    $constraint->aspectRatio();
                });
            } elseif ($height) {
                $image->resize(null, $height, function ($constraint) {
                    $constraint->aspectRatio();
                });
            }
            
            $pathInfo = pathinfo($path);
            $newPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . $suffix . '.' . $pathInfo['extension'];
            
            $image->save(Storage::disk('public')->path($newPath));
        }
    }

    /**
     * Get file URL.
     */
    public function getFileUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }

    /**
     * Validate file.
     */
    public function validateFile(UploadedFile $file, array $rules = []): array
    {
        $defaultRules = [
            'max_size' => 2048, // 2MB
            'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            'allowed_mimes' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp']
        ];
        
        $rules = array_merge($defaultRules, $rules);
        $errors = [];
        
        // Check file size
        if ($file->getSize() > $rules['max_size'] * 1024) {
            $errors[] = "Le fichier ne doit pas dépasser {$rules['max_size']}KB.";
        }
        
        // Check file type
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $rules['allowed_types'])) {
            $errors[] = "Type de fichier non autorisé. Types autorisés: " . implode(', ', $rules['allowed_types']);
        }
        
        // Check MIME type
        if (!in_array($file->getMimeType(), $rules['allowed_mimes'])) {
            $errors[] = "Type MIME non autorisé.";
        }
        
        return $errors;
    }
}
