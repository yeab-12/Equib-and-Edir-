@echo off
setlocal

cd /d %~dp0

echo Building Equb & Idir Manager demo...
if not exist .env copy .env.demo.example .env

C:\php83\php.exe artisan key:generate --force
if errorlevel 1 exit /b 1

call npm ci
if errorlevel 1 exit /b 1

call npm run build
if errorlevel 1 exit /b 1

C:\php83\php.exe artisan config:clear
C:\php83\php.exe artisan route:clear
C:\php83\php.exe artisan view:clear

echo Demo build finished.
echo Run: C:\php83\php.exe artisan serve --host=127.0.0.1 --port=8000
endlocal
