-- The postgis/postgis image already enables these extensions on the
-- database named by $POSTGRES_DB during first init; this file makes it
-- explicit and is a no-op on images/versions where that isn't the case.
CREATE EXTENSION IF NOT EXISTS postgis;
CREATE EXTENSION IF NOT EXISTS postgis_topology;
