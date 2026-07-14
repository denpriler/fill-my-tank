# Cache/queue/session/broadcasting backing store for FillMyTank, deployed on
# Dokploy as its own application. Build context is the repository root;
# Dockerfile path in Dokploy: docker/redis/Dockerfile.
FROM redis:7

COPY docker/redis/redis.conf /usr/local/etc/redis/redis.conf
COPY docker/redis/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 6379

ENTRYPOINT ["entrypoint.sh"]
