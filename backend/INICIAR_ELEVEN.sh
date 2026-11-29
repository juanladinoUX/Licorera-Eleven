#!/usr/bin/env bash
set -e
cd "$(dirname "$0")"
if [ ! -f .env ]; then cp .env.example .env; php artisan key:generate; fi
if [ ! -f vendor/autoload.php ]; then echo "Falta vendor/: ejecuta composer install"; exit 1; fi
exec php artisan serve --host=127.0.0.1 --port=8000
