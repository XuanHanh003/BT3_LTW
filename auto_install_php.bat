@echo off
echo ========================================
echo   PHP Portable Auto Installer
echo ========================================
echo.

REM Kiểm tra xem đã có PHP chưa
if exist "php\php.exe" (
    echo [INFO] PHP already exists in php\ folder
    php\php.exe -v
    echo.
    echo Do you want to reinstall? (Y/N)
    set /p REINSTALL="> "
    if /i not "%REINSTALL%"=="Y" (
        echo Installation cancelled.
        pause
        exit /b 0
    )
    echo Removing old PHP installation...
    rmdir /s /q php 2>nul
)

echo.
echo This script will automatically download and install PHP portable.
echo.
echo Checking PowerShell availability...
powershell -Command "Write-Host 'OK'" >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] PowerShell is required for auto-installation.
    echo.
    echo Please install PHP manually:
    echo   1. Download from: https://windows.php.net/download/
    echo   2. Extract to: %CD%\php
    echo   3. Run start.bat
    pause
    exit /b 1
)

echo [OK] PowerShell is available
echo.
echo Starting automatic installation...
echo This may take a few minutes depending on your internet connection.
echo.

REM Chạy PowerShell script để tải và cài đặt
powershell -ExecutionPolicy Bypass -File "%~dp0auto_install_php.ps1"

if %ERRORLEVEL% == 0 (
    echo.
    echo ========================================
    echo   Installation completed successfully!
    echo ========================================
    echo.
    echo Verifying installation...
    if exist "php\php.exe" (
        php\php.exe -v
        echo.
        echo [OK] PHP is ready to use!
        echo.
        echo You can now run: start.bat
    ) else (
        echo [ERROR] Installation failed. Please install manually.
    )
) else (
    echo.
    echo [ERROR] Installation failed.
    echo Please install PHP manually using install_php_portable.bat
)

echo.
pause

