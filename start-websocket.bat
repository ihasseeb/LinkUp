@echo off
cd /d "%~dp0"

echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║          LinkUp WebSocket Server Startup Script            ║
echo ╚════════════════════════════════════════════════════════════╝
echo.

REM Clear old connections
echo [1/3] Clearing old connections...
php clear_connection_table.php
echo.

REM Check PHP
echo [2/3] Verifying PHP installation...
php -v | find /i "php" >nul
if errorlevel 1 (
    echo ERROR: PHP not found in PATH
    echo Please add PHP to your system PATH or install XAMPP
    pause
    exit /b 1
)
echo ✓ PHP is available
echo.

REM Start WebSocket Server
echo [3/3] Starting WebSocket Server on port 8080...
echo.
echo Press Ctrl+C to stop the server
echo.
php public/index.php server/index

pause
