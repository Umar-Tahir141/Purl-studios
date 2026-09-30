<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Cache-busting for everything in public/images (and videos/fonts).
 *
 * Images are served with a 30-day browser cache and are cached again at
 * Cloudflare's edge, so replacing a file under the SAME name left visitors
 * on the old picture until their cache expired (incognito looked fine,
 * normal tabs did not).
 *
 * This middleware rewrites every local image URL in an HTML response from
 *   /images/foo.webp   ->   /images/foo.webp?v=3fa9c21b
 * where the version is a short hash of the file's CONTENT. Change the file
 * and its URL changes, so browsers and Cloudflare fetch the new one
 * immediately; leave it alone and the URL stays identical across deploys,
 * so nothing is re-downloaded needlessly.
 *
 * No Blade changes needed: works for every page, every asset() call and
 * og:image/twitter:image meta tags. A hand-written ?v=2 in a Blade file is
 * REPLACED by the content hash - otherwise the URL never changes when the
 * image is swapped and browsers keep showing the old picture.
 */
class VersionAssetUrls
{
    private const PATTERN = '#(?<=["\'\s,(])((?:https?://[^/"\'\s]+)?/(?:images|videos|fonts)/[^"\'\s?\#,)]+\.(?:webp|png|jpe?g|gif|svg|avif|ico|mp4|webm|woff2?))(?:\?v=[\w.\-]*)?(?=["\'\s,)&])#i';

    /** @var array<string, string|null> per-request memo */
    private array $versions = [];

    /** set after the first cache failure so we never wait on it twice */
    private static bool $cacheDown = false;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET')
            || $response instanceof BinaryFileResponse
            || $response instanceof StreamedResponse
            || ! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return $response;
        }

        $html = $response->getContent();
        if (! is_string($html) || $html === '') {
            return $response;
        }

        $hosts = array_filter([
            strtolower($request->getHost()),
            strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST)),
        ]);

        $rewritten = preg_replace_callback(self::PATTERN, function (array $m) use ($hosts) {
            $url = $m[1];

            // Absolute URLs: only version our own host.
            if (preg_match('#^https?://([^/]+)(/.*)$#i', $url, $abs)) {
                if (! in_array(strtolower($abs[1]), $hosts, true)) {
                    return $url;
                }
                $path = $abs[2];
            } else {
                $path = $url;
            }

            $version = $this->version($path);

            return $version ? $url . '?v=' . $version : $url;
        }, $html);

        if (is_string($rewritten)) {
            $response->setContent($rewritten);
        }

        return $response;
    }

    private function version(string $path): ?string
    {
        if (array_key_exists($path, $this->versions)) {
            return $this->versions[$path];
        }

        $file = public_path(rawurldecode(ltrim($path, '/')));
        if (! is_file($file)) {
            return $this->versions[$path] = null;
        }

        // Keyed on size + mtime so a replaced file is re-hashed, while the
        // hash itself (content based) stays stable across deploys.
        $key = 'asset-v:' . md5($path . '|' . filesize($file) . '|' . filemtime($file));

        // Always the local FILE cache, never the default store: the default
        // is Redis, and when Redis isn't running (e.g. local dev on Windows)
        // every lookup waited ~2s for the refused connection - dozens of
        // images per page made the site appear to never load.
        $hash = null;
        if (! self::$cacheDown) {
            try {
                $hash = Cache::store('file')->rememberForever($key, fn () => substr(hash_file('crc32b', $file), 0, 8));
            } catch (\Throwable $e) {
                self::$cacheDown = true;   // don't retry for the rest of the request
            }
        }

        $hash ??= substr((string) hash_file('crc32b', $file), 0, 8);

        return $this->versions[$path] = $hash;
    }
}
