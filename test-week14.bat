@echo off
title AutoGloss - Test SEO & Frontend Optimization (Week 14)
echo ================================================================
echo    AUTOGLOSS PAINT HUB - TEST SEO & FRONTEND (WEEK 14)
echo ================================================================
echo.
cd /d "%~dp0autogloss-laravel"
if exist "D:\xampapp\php\php.exe" (
    "D:\xampapp\php\php.exe" test-week14.php
) else (
    php test-week14.php
)
pause
