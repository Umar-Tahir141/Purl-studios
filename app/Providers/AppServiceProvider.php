<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Query logging is OPT-IN. It used to run unconditionally, which meant
        // every single query on every request was serialised to the log file
        // together with all of its bindings — including the base64 artwork
        // payloads written by the Tech Pack Builder. Enable it per-machine with
        // LOG_DB_QUERIES=true in .env when you actually need to debug queries.
        if (config('app.log_queries')) {
            DB::listen(function ($query) {
                Log::debug('DB QUERY', [
                    'sql' => $query->sql,
                    'time_ms' => $query->time,
                    'bindings' => $query->bindings,
                ]);
            });
        }
    }
}