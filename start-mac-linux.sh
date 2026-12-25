#!/usr/bin/env bash
cd "$(dirname "$0")"
echo "Starting Black Gold Consultants website at http://127.0.0.1:8000"
( sleep 2; (open http://127.0.0.1:8000 2>/dev/null || xdg-open http://127.0.0.1:8000 2>/dev/null) ) &
php artisan serve --port=8000
