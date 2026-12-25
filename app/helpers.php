<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('image_url')) {
    /**
     * Dapatkan URL gambar.
     *
     * Berkas statis di public/ (contoh public/images/*) disajikan melalui asset()
     * agar tetap tampil baik di lokal maupun Vercel. Unggahan disajikan dari disk
     * FILESYSTEM_DISK ("public" di lokal, "s3" di Vercel).
     *
     * @param  string|null  $path
     * @return string|null
     */
    function image_url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (file_exists(public_path($path))) {
            return asset($path);
        }

        return Storage::disk(config('filesystems.default'))->url($path);
    }
}
