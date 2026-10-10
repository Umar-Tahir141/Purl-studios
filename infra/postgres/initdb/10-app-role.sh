#!/bin/bash
# First boot only: create the application role that owns the app database.
set -euo pipefail
: "${APP_DB_PASSWORD:?APP_DB_PASSWORD secret is required}"
psql -v ON_ERROR_STOP=1 --username "$POSTGRES_USER" --dbname "$POSTGRES_DB" <<SQL
CREATE ROLE purlstudios LOGIN PASSWORD '${APP_DB_PASSWORD}';
ALTER DATABASE "${POSTGRES_DB}" OWNER TO purlstudios;
ALTER SCHEMA public OWNER TO purlstudios;
SQL
