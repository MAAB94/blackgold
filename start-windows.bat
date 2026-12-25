@echo off
cd /d "%~dp0"
echo Starting Black Gold Consultants website at http://127.0.0.1:8000
start "" http://127.0.0.1:8000
php artisan serve --port=8000
pause
