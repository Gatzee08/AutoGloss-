@echo off
title AutoGloss - Test Week 13 CORS & API Integration
echo ================================================================
echo    AUTOGLOSS PAINT HUB - TEST CORS & API INTEGRATION (WEEK 13)
echo ================================================================
echo.
cd /d "%~dp0autogloss-laravel"
if exist "D:\xampapp\php\php.exe" (
    "D:\xampapp\php\php.exe" test-week13.php
) else (
    php test-week13.php
)
pause
