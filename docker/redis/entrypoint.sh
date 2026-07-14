#!/bin/sh
# Entrypoint for the FillMyTank Redis container. REDIS_PASSWORD is supplied
# at runtime via Dokploy Environment Variables.
set -e

if [ -n "$REDIS_PASSWORD" ]; then
    exec redis-server /usr/local/etc/redis/redis.conf --requirepass "$REDIS_PASSWORD"
fi

exec redis-server /usr/local/etc/redis/redis.conf
