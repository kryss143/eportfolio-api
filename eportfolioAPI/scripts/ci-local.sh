#!/usr/bin/env bash
#
# Run the same checks as .github/workflows/laravel.yml, locally.
#
#   scripts/ci-local.sh            # Pint (style check) + PHPUnit
#   scripts/ci-local.sh --fix      # Pint fixes style, then PHPUnit
#
# Requires a local MongoDB (the suite drops and recreates collections in
# eportfolio_testing) and built frontend assets.
set -euo pipefail

cd "$(dirname "$0")/.."

export APP_ENV=testing
export DB_CONNECTION=mongodb
export MONGODB_URI="${MONGODB_URI:-mongodb://127.0.0.1:27017}"
export MONGODB_DATABASE=eportfolio_testing
export MAIL_MAILER=array
export QUEUE_CONNECTION=sync
export SESSION_DRIVER=array

if [[ ! -d vendor ]]; then
    composer install --no-interaction --prefer-dist --no-progress
fi

if [[ ! -f public/build/manifest.json ]]; then
    echo "==> Building frontend assets (public/build/manifest.json missing)"
    npm ci
    npm run build
fi

pint_args=(--test)
if [[ "${1:-}" == "--fix" ]]; then
    pint_args=()
    shift
fi

echo "==> Pint"
vendor/bin/pint "${pint_args[@]}"

echo "==> PHPUnit"
vendor/bin/phpunit --no-coverage "$@"
