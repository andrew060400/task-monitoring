@echo off
echo ========================================
echo Enable PHP intl Extension
echo ========================================
echo.

set PHP_INI=D:\xampp\php\php.ini

if not exist "%PHP_INI%" (
    echo [ERROR] php.ini not found at: %PHP_INI%
    echo Please check your XAMPP installation path.
    pause
    exit /b 1
)

echo [1/3] Backing up php.ini...
copy "%PHP_INI%" "%PHP_INI%.backup" >nul
echo Backup created: %PHP_INI%.backup
echo.

echo [2/3] Enabling intl extension...
powershell -Command "(Get-Content '%PHP_INI%') -replace ';extension=intl', 'extension=intl' | Set-Content '%PHP_INI%'"

if %errorlevel% neq 0 (
    echo [ERROR] Failed to update php.ini
    echo Please edit manually: %PHP_INI%
    echo Find line: ;extension=intl
    echo Change to: extension=intl
    pause
    exit /b 1
)

echo Extension intl enabled!
echo.

echo [3/3] Verifying...
D:\xampp\php\php.exe -m | findstr /i intl >nul

if %errorlevel% equ 0 (
    echo [SUCCESS] Extension intl is now active!
) else (
    echo [WARNING] Extension may not be active yet.
    echo Please restart Apache in XAMPP Control Panel.
)

echo.
echo ========================================
echo IMPORTANT: Restart Apache in XAMPP!
echo ========================================
echo.
echo Steps:
echo 1. Open XAMPP Control Panel
echo 2. Stop Apache
echo 3. Start Apache
echo 4. Test: D:\xampp\php\php.exe -m ^| findstr intl
echo.
pause

