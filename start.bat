@echo off
echo ========================================
echo Task Monitoring System - Quick Start
echo ========================================
echo.

REM Check if .env exists
if not exist "backend-ci\.env" (
    echo [WARNING] .env file not found!
    echo Copying env to .env...
    copy backend-ci\env backend-ci\.env
    echo.
    echo [IMPORTANT] Please edit backend-ci\.env with your database credentials!
    echo.
    pause
)

REM Check if vendor exists
if not exist "backend-ci\vendor" (
    echo [WARNING] Dependencies not installed!
    echo Installing dependencies...
    cd backend-ci
    
    REM Try to find PHP and Composer
    set PHP_EXE_TEMP=php
    set COMPOSER_CMD=composer
    where php >nul 2>&1
    if %errorlevel% neq 0 (
        if exist "C:\xampp\php\php.exe" (
            set PHP_EXE_TEMP=C:\xampp\php\php.exe
        ) else if exist "D:\xampp\php\php.exe" (
            set PHP_EXE_TEMP=D:\xampp\php\php.exe
        )
    )
    
    where composer >nul 2>&1
    if %errorlevel% neq 0 (
        if exist "C:\xampp\composer\composer.phar" (
            set COMPOSER_CMD=%PHP_EXE_TEMP% C:\xampp\composer\composer.phar
        ) else if exist "D:\xampp\composer\composer.phar" (
            set COMPOSER_CMD=%PHP_EXE_TEMP% D:\xampp\composer\composer.phar
        ) else (
            echo [ERROR] Composer not found!
            echo Please install Composer or run manually:
            echo   cd backend-ci
            echo   composer install
            cd ..
            pause
            exit /b 1
        )
    )
    
    %COMPOSER_CMD% install --ignore-platform-reqs
    cd ..
    echo.
)

echo Starting servers...
echo.

REM Find PHP executable
set PHP_EXE=php
where php >nul 2>&1
if %errorlevel% neq 0 (
    REM Try XAMPP PHP
    if exist "C:\xampp\php\php.exe" (
        set PHP_EXE=C:\xampp\php\php.exe
    ) else if exist "D:\xampp\php\php.exe" (
        set PHP_EXE=D:\xampp\php\php.exe
    ) else (
        echo [ERROR] PHP not found!
        echo Please install PHP or add it to PATH
        echo Or edit start.bat and set PHP_EXE manually
        pause
        exit /b 1
    )
)

REM Start CI4 Server
echo [1/2] Starting CI4 Server on http://localhost:8082...
start "CI4 Server" cmd /k "cd backend-ci && %PHP_EXE% spark serve --port 8082"

timeout /t 3 /nobreak >nul

REM Start WebSocket Server
echo [2/2] Starting WebSocket Server on ws://localhost:8081...
start "WebSocket Server" cmd /k "cd backend-ci && %PHP_EXE% spark websocket:serve 8081"

timeout /t 2 /nobreak >nul

echo.
echo ========================================
echo Servers started successfully!
echo ========================================
echo.
echo CI4 Server:     http://localhost:8082
echo WebSocket:      ws://localhost:8081
echo.
echo Open your browser and go to: http://localhost:8082
echo.
echo Press any key to close this window (servers will keep running)...
pause >nul

