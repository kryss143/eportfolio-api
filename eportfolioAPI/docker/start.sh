#!/bin/sh
# Supervisor: runs php-fpm and nginx together and restarts whichever dies.
#
# The container used to run `php artisan serve`, which is Laravel's
# single-process development server. Under concurrent traffic it reset
# connections (measured: 10 of 20 sequential requests failed) and it is not
# meant to face the internet. php-fpm handles requests from a worker pool.

PORT="${PORT:-8080}"

# nginx.conf ships with the default port; adapt it to the port the platform
# assigned (Render injects $PORT).
sed -i "s/listen 8080;/listen ${PORT};/" /etc/nginx/nginx.conf

start_php() {
    php-fpm -F &
    PHP_PID=$!
}

start_nginx() {
    nginx -g 'daemon off;' &
    NGINX_PID=$!
}

php_alive() {
    kill -0 "$PHP_PID" 2>/dev/null
}

nginx_alive() {
    kill -0 "$NGINX_PID" 2>/dev/null
}

# Real HTTP request through nginx -> php-fpm.
check_http() {
    curl -fsS -o /dev/null --max-time 3 "http://127.0.0.1:${PORT}/up"
}

shutdown() {
    kill "$PHP_PID" "$NGINX_PID" 2>/dev/null
    exit 0
}
trap shutdown TERM INT

# Bootstrap MongoDB before serving traffic. /init-db.sh runs
# `php artisan db:init`, which migrates and seeds only when the database has
# no data and leaves a populated database untouched (ContentSeeder truncates,
# so this guard is what keeps admin-edited content safe across redeploys).
# It exits 0 when MongoDB is unreachable; a failure must not block startup
# either — the API serves mock-data.json and the next boot retries.
echo "Bootstrapping MongoDB (skipped when data exists)..." >&2
if ! /init-db.sh; then
    echo "MongoDB bootstrap failed — starting anyway; the API will serve fallback data until it is fixed." >&2
fi

echo "Starting php-fpm..." >&2
start_php

# Wait for the FastCGI socket before starting nginx.
i=0
while [ $i -lt 50 ]; do
    if nc -z 127.0.0.1 9000; then
        break
    fi
    if ! php_alive; then
        echo "php-fpm died during startup." >&2
        exit 1
    fi
    sleep 0.2
    i=$((i + 1))
done

if ! nc -z 127.0.0.1 9000; then
    echo "php-fpm never became reachable; restarting container." >&2
    exit 1
fi

echo "Starting nginx on :${PORT}..." >&2
start_nginx

# Wait for the full stack (nginx + fpm) to answer a real request.
i=0
while [ $i -lt 50 ]; do
    if check_http; then
        break
    fi
    if ! nginx_alive || ! php_alive; then
        echo "A process died during startup; restarting container." >&2
        exit 1
    fi
    sleep 0.2
    i=$((i + 1))
done

if ! check_http; then
    echo "Stack never answered /up; restarting container." >&2
    exit 1
fi

# Supervise both processes forever.
while true; do
    if ! php_alive; then
        echo "php-fpm died — restarting it..." >&2
        start_php
        j=0
        while [ $j -lt 50 ]; do
            if nc -z 127.0.0.1 9000; then break; fi
            sleep 0.2
            j=$((j + 1))
        done
    fi

    if ! nginx_alive; then
        echo "nginx died — restarting it..." >&2
        start_nginx
    fi

    sleep 2
done
