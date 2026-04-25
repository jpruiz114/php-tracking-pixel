#!/usr/bin/env sh
set -eu

cd /var/www/html

composer install --no-interaction --no-ansi --prefer-dist

exec docker-php-entrypoint "$@"
