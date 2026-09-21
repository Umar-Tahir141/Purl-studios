<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves the site from exactly one hostname.
 *
 * Both purlstudios.com and www.purlstudios.com used to answer with a full
 * 200 and identical markup, and because partials/seo.blade.php builds the
 * canonical from url()->current(), each one declared ITSELF canonical. To a
 * crawler that is two complete copies of the site, each claiming to be the
 * original, while sitemap.xml lists only the non-www set - which is the kind
 * of conflict that parks pages on "Crawled - currently not indexed".
 *
 * Redirecting here rather than hardcoding a domain into the Blade head fixes
 * the cause instead of the symptom: the duplicate URLs stop resolving, and
 * because every request that reaches a view is now on the canonical host,
 * url()->current() produces the right canonical and og:url on its own.
 *
 * The target host comes from APP_URL, so staging and local keep working
 * without edits, and the direction follows APP_URL too - point it at a www
 * address and this redirects the other way.
 */
class RedirectToCanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        // A 301 on a POST would drop the request body, so only safe methods
        // (GET/HEAD/OPTIONS/TRACE) are redirected. Those are the only ones a
        // search engine issues anyway.
        if (! $request->isMethodSafe()) {
            return $next($request);
        }

        $appUrl = (string) config('app.url');
        $canonicalHost = parse_url($appUrl, PHP_URL_HOST);

        // No usable APP_URL, or already on the right host: nothing to do.
        if (! $canonicalHost || $request->getHost() === $canonicalHost) {
            return $next($request);
        }

        // Only bounce between the www and bare form of our OWN domain. Any
        // other host - a Fly preview URL, a health check, localhost - is left
        // alone rather than redirected somewhere it never asked to go.
        if ($this->withoutWww($request->getHost()) !== $this->withoutWww($canonicalHost)) {
            return $next($request);
        }

        $scheme = parse_url($appUrl, PHP_URL_SCHEME) ?: 'https';

        // getRequestUri() keeps both the path and the query string, so the
        // redirect lands on the same page rather than dumping users on "/".
        return redirect()->away(
            $scheme . '://' . $canonicalHost . $request->getRequestUri(),
            301
        );
    }

    private function withoutWww(string $host): string
    {
        return preg_replace('/^www\./i', '', $host);
    }
}
