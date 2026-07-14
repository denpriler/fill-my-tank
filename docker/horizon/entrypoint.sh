#!/bin/sh
# Entrypoint for the FillMyTank Horizon (queue worker) container. Runtime
# configuration comes entirely from Dokploy Environment Variables.
set -e

# Depends on runtime env vars, so it must happen at container start, not
# during the Docker build. Migrations are intentionally NOT run here — only
# docker/app's entrypoint does that, to avoid duplicate/concurrent runs.
php artisan config:cache

exec "$@"
