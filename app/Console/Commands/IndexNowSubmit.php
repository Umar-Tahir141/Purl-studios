<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Pings IndexNow (Bing, Yandex, Seznam, Naver) so changed pages are recrawled
 * within minutes instead of whenever the crawler next wanders by.
 *
 *   php artisan indexnow:submit                      every URL in public/sitemap.xml
 *   php artisan indexnow:submit https://purlstudios.com/pricing https://purlstudios.com/faqs
 *
 * Run it AFTER a deploy is live: the engine verifies ownership by fetching
 * {site}/{key}.txt from the live site, so the key file must already be served.
 * Only submit pages that were added or changed - resubmitting unchanged URLs
 * over and over gets throttled (HTTP 429).
 */
class IndexNowSubmit extends Command
{
    protected $signature = 'indexnow:submit {urls?* : Specific URLs. Omit to submit every URL in public/sitemap.xml}';

    protected $description = 'Notify Bing and other IndexNow search engines that pages were added or updated';

    public function handle(): int
    {
        $key      = (string) config('services.indexnow.key');
        $site     = rtrim((string) config('services.indexnow.site'), '/');
        $endpoint = (string) config('services.indexnow.endpoint');
        $host     = parse_url($site, PHP_URL_HOST);

        if ($key === '' || ! $host) {
            $this->error('services.indexnow.key / services.indexnow.site are not configured.');
            return self::FAILURE;
        }

        // The same key must be in public/{key}.txt, or the engine rejects every request (403).
        $keyFile = public_path($key . '.txt');
        if (! is_file($keyFile) || trim((string) file_get_contents($keyFile)) !== $key) {
            $this->error("public/{$key}.txt is missing or does not contain the key.");
            return self::FAILURE;
        }

        $urls = $this->argument('urls') ?: $this->sitemapUrls();

        $valid = [];
        foreach ($urls as $url) {
            $url = trim($url);
            if ($url === '') {
                continue;
            }
            if (parse_url($url, PHP_URL_HOST) !== $host) {
                $this->warn("Skipped (not on {$host}): {$url}");
                continue;
            }
            $valid[$url] = true;
        }
        $valid = array_keys($valid);

        if (! $valid) {
            $this->error('No URLs to submit.');
            return self::FAILURE;
        }

        $ok = true;
        foreach (array_chunk($valid, 10000) as $batch) {          // IndexNow limit per request
            $response = Http::timeout(20)->acceptJson()->post($endpoint, [
                'host'        => $host,
                'key'         => $key,
                'keyLocation' => "{$site}/{$key}.txt",
                'urlList'     => $batch,
            ]);

            $status = $response->status();
            $meaning = match ($status) {
                200     => 'OK - URLs received.',
                202     => 'Accepted - key validation pending; URLs are queued.',
                400     => 'Bad request - malformed submission.',
                403     => "Forbidden - key not valid. Is {$site}/{$key}.txt live and does it contain the key?",
                422     => "Unprocessable - URLs don't belong to {$host}, or the key doesn't match.",
                429     => 'Too many requests - wait before submitting again (avoid resubmitting unchanged URLs).',
                default => 'Unexpected response: ' . mb_substr($response->body(), 0, 200),
            };

            if (in_array($status, [200, 202], true)) {
                $this->info('Submitted ' . count($batch) . " URL(s): HTTP {$status} {$meaning}");
            } else {
                $this->error("HTTP {$status}: {$meaning}");
                $ok = false;
            }
        }

        if ($ok && $this->output->isVerbose()) {
            foreach ($valid as $url) {
                $this->line("  {$url}");
            }
        }

        return $ok ? self::SUCCESS : self::FAILURE;
    }

    /** Every <loc> in public/sitemap.xml. */
    private function sitemapUrls(): array
    {
        $path = public_path('sitemap.xml');
        if (! is_file($path)) {
            $this->error('public/sitemap.xml not found - pass URLs explicitly instead.');
            return [];
        }

        preg_match_all('#<loc>\s*([^<]+?)\s*</loc>#i', (string) file_get_contents($path), $m);

        return array_map('html_entity_decode', $m[1]);
    }
}
