<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    /**
     * Menyajikan file publik dari disk 'public' (storage/app/public)
     * agar tetap tampil di shared hosting tanpa symlink public/storage.
     */
    public function show(string $path): BinaryFileResponse|StreamedResponse|Response
    {
        $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');

        if ($normalizedPath === '' || str_contains($normalizedPath, "\0")) {
            abort(404);
        }

        foreach (explode('/', $normalizedPath) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..' || str_starts_with($segment, '.')) {
                abort(404);
            }
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($normalizedPath)) {
            abort(404);
        }

        $headers = [
            'Content-Type' => $this->resolveMimeType($normalizedPath, $disk),
            'Cache-Control' => 'public, max-age=86400',
        ];

        $fullPath = $disk->path($normalizedPath);
        if (is_file($fullPath) && is_readable($fullPath)) {
            return response()->file($fullPath, $headers);
        }

        return $disk->response($normalizedPath, null, $headers);
    }

    /**
     * Menentukan MIME type dari ekstensi file agar tetap aman meski ekstensi fileinfo PHP nonaktif.
     */
    private function resolveMimeType(string $path, mixed $disk): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        $map = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
        ];

        if (isset($map[$extension])) {
            return $map[$extension];
        }

        return $disk->mimeType($path) ?: 'application/octet-stream';
    }
}
