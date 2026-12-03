<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class MediaUrl
{
    /**
     * Normalize a relative storage path on the public disk.
     */
    private static function normalize(?string $storagePath): ?string
    {
        if ($storagePath === null) {
            return null;
        }

        $trimmed = trim($storagePath);
        if ($trimmed === '') {
            return null;
        }

        return ltrim(preg_replace('#^/?storage/#', '', $trimmed) ?? $trimmed, '/');
    }

    /**
     * Determine whether the given relative path exists on the public disk.
     */
    public static function exists(?string $storagePath): bool
    {
        if ($storagePath === null || filter_var($storagePath, FILTER_VALIDATE_URL)) {
            return false;
        }

        $normalized = self::normalize($storagePath);
        if ($normalized === null) {
            return false;
        }

        return Storage::disk('public')->exists($normalized);
    }

    /**
     * Resolve a live public-disk URL if present on disk, or fall back cleanly.
     */
    public static function resolve(?string $storagePath, ?string $fallbackPublicAsset = null): ?string
    {
        if ($storagePath !== null && filter_var($storagePath, FILTER_VALIDATE_URL)) {
            return $storagePath;
        }

        $normalized = self::normalize($storagePath);
        if ($normalized !== null && Storage::disk('public')->exists($normalized)) {
            return asset('storage/' . $normalized);
        }

        return $fallbackPublicAsset ? asset(ltrim($fallbackPublicAsset, '/')) : null;
    }
}
