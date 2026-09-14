#!/usr/bin/env bash
set -euo pipefail

# These are runtime state, not image content - the build context deliberately
# ships the directories empty, so make sure they exist and are writable before
# Laravel boots. config/view.php resolves its compiled path with
# realpath(storage_path('framework/views')), which returns false (and throws
# "Please provide a valid cache path.") if the directory is missing.
mkdir -p \
  storage/framework/cache/data \
  storage/framework/sessions \
  storage/framework/views \
  storage/logs \
  bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

# Deferred from the image build: at build time there is no APP_KEY and no
# environment, so package discovery is done here instead.
php artisan package:discover --ansi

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
    # --queue is NOT optional here. Chat events declare their own queues
    # (ChatMessageSent and MessagesRead use 'chat-realtime'; the Conversation*
    # events use 'chat-meta'), and queue:work without --queue consumes ONLY
    # 'default'. Every chat broadcast therefore piled up unconsumed in Redis,
    # so messages never reached Reverb and chat appeared frozen until a page
    # refresh - while typing indicators kept working, because those are client
    # events that never touch the server.
    #
    # Order sets priority: realtime messages first, then chat metadata, then
    # everything else (mail, notifications).
    exec php artisan queue:work redis \
      --queue=chat-realtime,chat-meta,default \
      --tries=3 --max-time=3600 --sleep=3 --backoff=5
    ;;
  *)
    exec "$@"
    ;;
esac
