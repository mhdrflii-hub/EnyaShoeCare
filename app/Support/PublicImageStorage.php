<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PublicImageStorage
{
    public function store(UploadedFile $file, string $directory): string
    {
        $path = $file->store('managed/'.$directory, 'public');

        if ($path === false) {
            throw new RuntimeException('Gambar gagal disimpan. Silakan coba kembali.');
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path !== null && str_starts_with($path, 'managed/')) {
            $disk = Storage::disk('public');

            if ($disk->exists($path) && ! $disk->delete($path)) {
                throw new RuntimeException('Gambar lama gagal dihapus dari penyimpanan.');
            }
        }
    }

    public function url(?string $path, string $legacyFallback = 'services/deep-clean.jpg'): string
    {
        if ($path === null || $path === '') {
            return asset('images/'.$legacyFallback);
        }

        if (str_starts_with($path, 'managed/')) {
            return Storage::disk('public')->url($path);
        }

        return asset('images/'.$path);
    }
}
