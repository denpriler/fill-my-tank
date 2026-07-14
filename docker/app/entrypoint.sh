#!/bin/sh
# Entrypoint for the FillMyTank web container. Runtime configuration (DB,
# Redis, app key, etc.) comes entirely from Dokploy Environment Variables —
# nothing here is baked in at build time.
set -e

# Config/route/event caching depends on runtime env vars, so it must happen
# at container start, not during the Docker build.
php artisan config:cache
php artisan route:cache
php artisan event:cache

# Opt-in migration runner. Only the app container should run this — Horizon
# and Reverb do not — to avoid concurrent/duplicate `migrate` runs across
# the three Dokploy applications on deploy.
if [ "$RUN_MIGRATIONS" = "true" ]; then
    php artisan migrate --force
fi

exec "$@"
