@echo off
REM Tự động tìm PHP từ PATH, XAMPP, WAMP hoặc thư mục hiện tại
set PHP_EXE=

REM Kiểm tra PHP trong PATH trước
where php.exe >nul 2>&1
if %ERRORLEVEL% == 0 (
    set PHP_EXE=php.exe
    goto :found
)

REM Kiểm tra XAMPP
if exist "C:\xampp\php\php.exe" (
    set PHP_EXE=C:\xampp\php\php.exe
    goto :found
)

REM Kiểm tra WAMP
if exist "C:\wamp64\bin\php" (
    for /f "delims=" %%i in ('dir /b /s "C:\wamp64\bin\php\php*\php.exe" 2^>nul ^| findstr /v "old"') do (
        set PHP_EXE=%%i
        goto :found
    )
)

REM Kiểm tra PHP portable trong thư mục hiện tại
if exist "php\php.exe" (
    set PHP_EXE=php\php.exe
    goto :found
)

REM Nếu không tìm thấy PHP
echo ========================================
echo   ERROR: PHP not found!
echo ========================================
echo.
echo PHP is required to run this application.
echo.
echo Please choose one of the following options:
echo.
echo Option 1: Auto-install PHP Portable (Recommended - Easiest)
echo   Run: auto_install_php.bat
echo   This will automatically download and install PHP.
echo.
echo Option 2: Manual Install PHP Portable
echo   1. Download PHP from: https://windows.php.net/download/
echo   2. Extract to: %CD%\php
echo   3. Run start.bat again
echo.
echo Option 3: Install XAMPP
echo   1. Download from: https://www.apachefriends.org/
echo   2. Install XAMPP
echo   3. Run start.bat again
echo.
echo Option 4: Add PHP to PATH
echo   1. Install PHP
echo   2. Add PHP to Windows PATH environment variable
echo   3. Run start.bat again
echo.
echo ========================================
echo.
echo Do you want to run auto-installer now? (Y/N)
set /p AUTO_INSTALL="> "
if /i "%AUTO_INSTALL%"=="Y" (
    call auto_install_php.bat
    if %ERRORLEVEL% == 0 (
        echo.
        echo Retrying start.bat...
        call "%~f0"
        exit /b %ERRORLEVEL%
    )
)
pause
exit /b 1

:found

echo ========================================
echo   Task Manager - Starting Server
echo ========================================
echo.
echo Running setup...
"%PHP_EXE%" setup.php
echo.
echo Starting PHP server on http://localhost:8000
echo.
echo Open your browser and go to: http://localhost:8000/frontend/index.php
echo Press Ctrl+C to stop the server
echo.
echo ========================================
echo.
"%PHP_EXE%" -S localhost:8000 -t .

