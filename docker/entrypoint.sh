#!/bin/sh
set -e

if [ -z "$APP_KEY" ]; then
    echo "APP_KEY is not set. Add it to the environment variables (generate one with: php artisan key:generate --show)." >&2
    exit 1
fi

as_app() {
    su -s /bin/sh www-data -c "$1"
}

# A freshly mounted volume can be empty and owned by root.
mkdir -p storage/app/private storage/app/public storage/app/database
chown -R www-data:www-data storage/app

if [ "$DB_CONNECTION" = "sqlite" ]; then
    as_app 'touch "$DB_DATABASE"'
fi

as_app 'php artisan migrate --force'
as_app 'php artisan optimize'

exec "$@"
