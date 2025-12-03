@echo off
echo ========================================
echo   Checking System Requirements
echo ========================================
echo.

set PHP_FOUND=0

REM Kiểm tra PHP trong PATH
where php.exe >nul 2>&1
if %ERRORLEVEL% == 0 (
    echo [OK] PHP found in PATH
    php.exe -v
    set PHP_FOUND=1
    goto :check_sqlite
)

REM Kiểm tra XAMPP
if exist "C:\xampp\php\php.exe" (
    echo [OK] PHP found in XAMPP
    C:\xampp\php\php.exe -v
    set PHP_FOUND=1
    goto :check_sqlite
)

REM Kiểm tra WAMP
if exist "C:\wamp64\bin\php" (
    for /f "delims=" %%i in ('dir /b /s "C:\wamp64\bin\php\php*\php.exe" 2^>nul ^| findstr /v "old"') do (
        echo [OK] PHP found in WAMP
        "%%i" -v
        set PHP_FOUND=1
        goto :check_sqlite
    )
)

REM Kiểm tra PHP portable
if exist "php\php.exe" (
    echo [OK] PHP found in local php folder
    php\php.exe -v
    set PHP_FOUND=1
    goto :check_sqlite
)

echo [ERROR] PHP not found!
echo.
echo Please install PHP using one of these methods:
echo   1. Download PHP portable and extract to php\ folder
echo   2. Install XAMPP
echo   3. Add PHP to PATH
echo.
goto :end

:check_sqlite
echo.
echo Checking SQLite support...
if %PHP_FOUND% == 1 (
    where php.exe >nul 2>&1
    if %ERRORLEVEL% == 0 (
        php.exe -m | findstr /i "sqlite" >nul
    ) else if exist "C:\xampp\php\php.exe" (
        C:\xampp\php\php.exe -m | findstr /i "sqlite" >nul
    ) else if exist "php\php.exe" (
        php\php.exe -m | findstr /i "sqlite" >nul
    )
    
    if %ERRORLEVEL% == 0 (
        echo [OK] SQLite extension is available
    ) else (
        echo [WARNING] SQLite extension not found (may still work)
    )
)

:end
echo.
echo ========================================
pause

