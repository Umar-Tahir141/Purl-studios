#!/usr/bin/env bash
set -euo pipefail

# Fly injects secrets as runtime env vars, so Laravel's config cache MUST be
# built here (at container start) and never at image build time - otherwise the
# cached config would bake in build-time placeholder values.
php artisan config:cache
php artisan route:cache
php artisan view:cache

case "${1:-web}" in
  web)
    exec supervisord -c /etc/supervisord.conf
    ;;
  reverb)
    exec php artisan reverb:start --host=0.0.0.0 --port=8080
    ;;
  worker)
    exec php artisan queue:work redis --tries=3 --max-time=3600 --sleep=3 --backoff=5
    ;;
  *)
    exec "$@"
    ;;
esac
