<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipFileController extends Controller
{
    public const DISK = 'local';

    private const INLINE_EXTENSIONS = ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'gif'];

    public static function diskFor(?string $path): ?string
    {
        if (!$path || !self::isSafePath($path)) {
            return null;
        }
        if (Storage::disk(self::DISK)->exists($path)) {
            return self::DISK;
        }
        // Fallback for files uploaded to the legacy public disk before migration.
        if (Storage::disk('public')->exists($path)) {
            return 'public';
        }

        return null;
    }

    public static function fullPath(?string $path): ?string
    {
        $disk = self::diskFor($path);

        return $disk ? Storage::disk($disk)->path($path) : null;
    }

    public static function delete(?string $path): void
    {
        if (!$path || !self::isSafePath($path)) {
            return;
        }
        foreach ([self::DISK, 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                Storage::disk($disk)->delete($path);
            }
        }
    }

    private static function isSafePath(string $path): bool
    {
        return !str_contains($path, '..')
            && !str_contains($path, "\0")
            && !str_contains($path, '\\')
            && !str_starts_with($path, '/');
    }

    public function show(Request $request, string $path)
    {
        $path = ltrim($path, '/');
        if (!self::isSafePath($path) || !preg_match('#^arsip/bidang([1-4])/([a-z0-9_]+)/.+$#i', $path, $match)) {
            abort(404);
        }

        $user = $request->user();
        $bidang = $match[1];
        $subdir = strtolower($match[2]);

        $allowed = $user && $user->is_active && (
            $user->canAccessBidang($bidang)
            || ($bidang === '4' && $subdir === 'disposisi' && $user->hasRole('waka_2'))
        );
        abort_unless($allowed, 403, 'Anda tidak memiliki hak akses untuk membuka berkas arsip ini.');

        $disk = self::diskFor($path);
        abort_unless($disk !== null, 404, 'Berkas arsip tidak ditemukan.');

        $filename = basename($path);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ];

        if (in_array($ext, self::INLINE_EXTENSIONS, true)) {
            $headers['Content-Disposition'] = 'inline; filename="' . str_replace('"', '', $filename) . '"';

            return response()->file(Storage::disk($disk)->path($path), $headers);
        }

        return Storage::disk($disk)->download($path, $filename, $headers);
    }
}
