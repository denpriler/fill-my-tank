# Database element for FillMyTank, deployed on Dokploy as its own
# application (per docs/CONTEXT_MAP.md's Geo & Discovery context needs
# PostGIS for station geo-queries). The base image already ships init
# scripts that enable the postgis/postgis_topology extensions on the
# database named by $POSTGRES_DB; docker/postgres/initdb adds an explicit,
# idempotent statement on top as a safety net. Build context is the
# repository root; Dockerfile path in Dokploy: docker/postgres/Dockerfile.
FROM postgis/postgis:17-3.5

COPY docker/postgres/initdb/ /docker-entrypoint-initdb.d/

EXPOSE 5432
