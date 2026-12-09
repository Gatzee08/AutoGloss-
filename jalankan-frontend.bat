@echo off
title AutoGloss - Frontend SPA Server (Cross-Origin :3000)
echo ================================================================
echo    AUTOGLOSS FRONTEND SPA (CROSS-ORIGIN http://localhost:3000)
echo ================================================================
echo Direktori Frontend: %~dp0Pem. Web - Copy
echo Target Laravel API: http://127.0.0.1:8000
echo.
echo Pastikan jalankan-server.bat (Laravel :8000) juga sedang berjalan!
echo Buka browser di: http://localhost:3000
echo Tekan CTRL + C untuk menghentikan server frontend.
echo ================================================================
echo.
cd /d "%~dp0Pem. Web - Copy"
if exist "D:\xampapp\php\php.exe" (
    "D:\xampapp\php\php.exe" -S localhost:3000
) else (
    php -S localhost:3000
)
pause
