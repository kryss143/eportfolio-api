#!/bin/sh
# Deploy-time MongoDB bootstrap, invoked by start.sh before php-fpm starts.
#
# `db:init` is safe to run on every boot: it migrates and seeds only when the
# database has no data, and skips (leaving content untouched) otherwise.
# It also exits 0 when MongoDB is unreachable so a database outage never stops
# the container; the API degrades to mock-data.json in that case.
#
# Run it by hand in a running container with:
#   docker exec <container> /init-db.sh
set -u

cd /app || exit 1

exec php artisan db:init "$@"
