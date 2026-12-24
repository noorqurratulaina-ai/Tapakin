@echo off
cd /d "%~dp0"
where php >nul 2>nul || (echo PHP belum terpasang atau belum ada di PATH. Baca BACA-DULU.txt & pause & exit /b)
start "" http://127.0.0.1:8000
php artisan serve
pause
