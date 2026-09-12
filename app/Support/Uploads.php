<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Single source of truth for where user-generated uploads live.
 *
 * Development keeps using the local "public" disk (permanent /storage URLs).
 * Production points UPLOADS_DISK at "r2", a PRIVATE bucket - so object URLs
 * must be short-lived signed URLs rather than permanent public ones.
 *
 * Nothing here changes behaviour when UPLOADS_DISK is unset: disk() returns
 * "public" and url() returns exactly what Storage::url() returned before.
 */
class Uploads
{
    /**
     * Disk name used for NEW user uploads.
     */
    public static function disk(): string
    {
        return (string) config('filesystems.uploads', 'public');
    }

    /**
     * Store an uploaded file on the configured uploads disk.
     */
    public static function store($file, string $directory): string|false
    {
        return $file->store($directory, self::disk());
    }

    /**
     * Resolve a browser-usable URL for a stored object.
     *
     * Private object stores (R2/S3 without public visibility) get a temporary
     * signed URL. Public/local disks keep their permanent URL, so existing
     * historical rows stored on the "public" disk keep working untouched.
     *
     * @param  string|null  $path  Disk-relative path.
     * @param  string|null  $disk  Overrides the configured disk - pass the row's
     *                             own stored disk for historical records.
     */
    public static function url(?string $path, ?string $disk = null, int $minutes = 30): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        // Already an absolute URL (e.g. a Google avatar) - leave it alone.
        if (preg_match('#^(https?:)?//#i', $path) === 1) {
            return $path;
        }

        $disk = $disk !== null && $disk !== '' ? $disk : self::disk();
        $filesystem = Storage::disk($disk);

        if (self::isPrivate($disk)) {
            try {
                return $filesystem->temporaryUrl($path, now()->addMinutes($minutes));
            } catch (\Throwable $e) {
                // Driver cannot sign (misconfiguration) - fall through rather
                // than 500ing a whole page over one thumbnail.
                report($e);
            }
        }

        try {
            return $filesystem->url($path);
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }

    /**
     * True when the disk is an object store that is not publicly readable.
     */
    protected static function isPrivate(string $disk): bool
    {
        $config = config("filesystems.disks.{$disk}");

        if (!is_array($config) || ($config['driver'] ?? null) !== 's3') {
            return false;
        }

        return ($config['visibility'] ?? 'private') !== 'public';
    }
}
