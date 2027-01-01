<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MediaService
{
    /**
     * Create a new class instance.
     */
    private string $disk;

    public function __construct()
    {
        $this->disk = (string) config('filesystems.default', 'public');
    }

    public function uploadThumbnail(UploadedFile $file, string $directory = 'thumbnails'): string
    {
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        $filename = Str::uuid()->toString() . '.' . $extension;

        $path = Storage::disk($this->disk)->putFileAs(
            trim($directory, '/'),
            $file,
            $filename,
            ['visibility' => 'public'],
        );

        if ($path === false) {
            throw new RuntimeException('Gagal menyimpan file thumbnail ke storage.');
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (Storage::disk($this->disk)->exists($path)) {
            Storage::disk($this->disk)->delete($path);
        }
    }
}
