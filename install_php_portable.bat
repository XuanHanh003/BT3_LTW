@echo off
echo ========================================
echo   PHP Portable Installer Helper
echo ========================================
echo.
echo This script will help you download and install PHP portable.
echo.
echo Step 1: Download PHP
echo   - Visit: https://windows.php.net/download/
echo   - Download: PHP 8.2 Thread Safe (TS) ZIP
echo   - Example: php-8.2.x-Win32-vs16-x64.zip
echo.
echo Step 2: Extract to php folder
echo   - Extract the ZIP file
echo   - Copy all files to: %CD%\php
echo.
echo Step 3: Verify installation
echo   - Run: php\php.exe -v
echo.
echo ========================================
echo.
echo Do you want to open the download page? (Y/N)
set /p OPEN="> "
if /i "%OPEN%"=="Y" (
    start https://windows.php.net/download/
)
echo.
echo After downloading and extracting PHP to the php\ folder,
echo run start.bat to start the application.
echo.
pause

