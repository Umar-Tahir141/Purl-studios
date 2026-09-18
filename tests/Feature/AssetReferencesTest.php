<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * Asserts every static file referenced from a Blade view exists in public/ with
 * EXACTLY the referenced spelling.
 *
 * Windows filesystems are case-insensitive, so asset('images/YouTube.png')
 * happily serves public/images/Youtube.png in local development and then 404s
 * on the Linux container in production. That is precisely how the footer's
 * YouTube icon and the underline graphic on three marketing pages
 * (images/vector.png vs Vector.png) shipped broken.
 *
 * The check is deliberately case-sensitive even on Windows: it compares against
 * the real directory listing rather than trusting file_exists(), which would
 * pass locally regardless of case.
 *
 * Limitation: only fully literal references can be verified. A path built at
 * runtime - asset('images/' . $row['img']), or an @foreach over a data array -
 * is skipped, because its value is not knowable without executing the view.
 * Prefer literal paths in views where the asset is fixed.
 */
class AssetReferencesTest extends TestCase
{
    public function test_every_referenced_public_asset_exists_with_exact_case(): void
    {
        $root = dirname(__DIR__, 2);
        $viewsPath = $root . '/resources/views';
        $publicPath = $root . '/public';

        $this->assertDirectoryExists($viewsPath);

        $missing = [];
        $referenced = 0;

        foreach ($this->bladeFiles($viewsPath) as $file) {
            $source = file_get_contents($file->getPathname());
            if ($source === false) {
                continue;
            }

            foreach ($this->assetPathsIn($source) as $assetPath) {
                $referenced++;

                if (!$this->existsWithExactCase($publicPath, $assetPath)) {
                    $view = str_replace($root . '/', '', $file->getPathname());
                    $missing[] = "{$view} -> public/{$assetPath}";
                }
            }
        }

        $this->assertGreaterThan(0, $referenced, 'No asset references found - the scanner is broken.');

        $this->assertSame(
            [],
            array_unique($missing),
            "Views reference files that do not exist in public/ with that exact spelling. "
            . "These resolve on Windows but 404 on Linux in production:\n  - "
            . implode("\n  - ", array_unique($missing))
        );
    }

    /**
     * Pulls asset('...') / Vite::asset('...') arguments and plain "/images/..."
     * src attributes, keeping only local static files.
     *
     * @return array<int, string>
     */
    private function assetPathsIn(string $source): array
    {
        $paths = [];

        // asset('images/foo.png') - the closing paren is required so that a
        // CONCATENATED call such as asset('images/' . $row['img']) is skipped
        // rather than half-captured. Without it the scanner grabs the literal
        // prefix "images/" and then reports public/images/ as a missing file.
        if (preg_match_all("/asset\(\s*'([^']+)'\s*\)/", $source, $m)) {
            $paths = array_merge($paths, $m[1]);
        }

        // src="/images/foo.png"  or  src="/fonts/bar.woff2"
        if (preg_match_all('/(?:src|href)\s*=\s*"(\/(?:images|fonts|js|css)\/[^"{}]+)"/', $source, $m)) {
            $paths = array_merge($paths, $m[1]);
        }

        $clean = [];

        foreach ($paths as $path) {
            $path = ltrim(trim($path), '/');

            // Skip Vite-built entries (resources/...), absolute URLs, and
            // anything containing a Blade expression - none are static files.
            if ($path === ''
                || str_ends_with($path, '/')          // a directory, not a file
                || str_starts_with($path, 'resources/')
                || str_starts_with($path, 'http')
                || str_contains($path, '{{')
                || str_contains($path, '$')) {
                continue;
            }

            $clean[] = $path;
        }

        return $clean;
    }

    /**
     * file_exists() is case-insensitive on Windows, so walk the real directory
     * listing segment by segment instead.
     */
    private function existsWithExactCase(string $publicPath, string $relative): bool
    {
        $current = $publicPath;

        foreach (explode('/', $relative) as $segment) {
            $entries = @scandir($current);

            if ($entries === false || !in_array($segment, $entries, true)) {
                return false;
            }

            $current .= '/' . $segment;
        }

        return true;
    }

    /**
     * @return iterable<SplFileInfo>
     */
    private function bladeFiles(string $path): iterable
    {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file instanceof SplFileInfo && $file->isFile() && str_ends_with($file->getFilename(), '.blade.php')) {
                yield $file;
            }
        }
    }
}
