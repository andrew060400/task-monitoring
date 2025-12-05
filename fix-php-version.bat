@echo off
echo ========================================
echo Fix PHP Version Compatibility
echo ========================================
echo.

cd backend-ci

echo [1/3] Removing old dependencies...
if exist composer.lock del composer.lock
if exist vendor rmdir /s /q vendor

echo.
echo [2/3] Installing dependencies with PHP 7.4...
set PHP_EXE=php
set COMPOSER_CMD=composer

where php >nul 2>&1
if %errorlevel% neq 0 (
    if exist "D:\xampp\php\php.exe" (
        set PHP_EXE=D:\xampp\php\php.exe
    ) else if exist "C:\xampp\php\php.exe" (
        set PHP_EXE=C:\xampp\php\php.exe
    ) else (
        echo [ERROR] PHP not found!
        echo Please install PHP or specify path manually
        cd ..
        pause
        exit /b 1
    )
)

where composer >nul 2>&1
if %errorlevel% neq 0 (
    if exist "D:\xampp\composer\composer.phar" (
        set COMPOSER_CMD=%PHP_EXE% D:\xampp\composer\composer.phar
    ) else if exist "C:\xampp\composer\composer.phar" (
        set COMPOSER_CMD=%PHP_EXE% C:\xampp\composer\composer.phar
    ) else (
        echo [ERROR] Composer not found!
        echo Please install Composer or run manually
        echo.
        echo You can install dependencies manually with:
        echo %PHP_EXE% -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
        echo %PHP_EXE% composer-setup.php
        echo %PHP_EXE% composer.phar install --ignore-platform-reqs
        cd ..
        pause
        exit /b 1
    )
)

echo Using: %COMPOSER_CMD%
echo.

%COMPOSER_CMD% install --ignore-platform-reqs

if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Installation failed!
    echo Please check the error message above.
    cd ..
    pause
    exit /b 1
)

echo.
echo [3/3] Done!
echo.
echo ========================================
echo Dependencies installed successfully!
echo ========================================
echo.
echo You can now run: start.bat
echo.
pause

