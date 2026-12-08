<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SecureUploadService
{
    /**
     * Validasi konten berbahaya dan simpan file dengan nama UUID.
     */
    public function storeSafeFile(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        // 1. Deteksi polyglot / sisipan kode PHP atau script di dalam konten file
        $content = file_get_contents($file->getRealPath());
        if (preg_match('/<\?php|<\?=|<script\b/i', $content)) {
            throw ValidationException::withMessages([
                'file' => ['Upload ditolak: terdeteksi sisipan script berbahaya di dalam file.'],
            ]);
        }

        // 2. Rename file dengan UUID + ekstensi hasil deteksi MIME server
        $safeExtension = $file->extension();
        $randomName = Str::uuid()->toString() . '.' . $safeExtension;

        // 3. Simpan ke disk ('public' untuk poster katalog, 'local' untuk direktori non-public)
        return $file->storeAs($directory, $randomName, $disk);
    }
}
