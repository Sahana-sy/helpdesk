@echo off
setlocal
title IT Centre Help Desk
cd /d "%~dp0" || exit /b 1
set "HERD_BIN=%USERPROFILE%\.config\herd\bin"
if not exist "%HERD_BIN%\php.bat" (
    echo Herd's PHP was not found. Open Laravel Herd and complete its setup.
    pause
    exit /b 1
)
set "PATH=%HERD_BIN%;%PATH%"
set "PHP_CLI_SERVER_WORKERS=1"
echo Open the address Laravel prints below. Keep this window open.
echo Press Ctrl+C to stop the server.
call "%HERD_BIN%\php.bat" artisan serve --no-reload
if errorlevel 1 pause
