@echo off
REM ============================================
REM Motor Service - Deployment Script (Windows)
REM ============================================
REM Script untuk otomasi deployment aplikasi
REM Motor Service menggunakan Docker (Windows)
REM ============================================

setlocal enabledelayedexpansion

set APP_NAME=motor-service
set COMPOSE_FILE=docker-compose.yml
set DB_CONTAINER=motor-service-db
set APP_CONTAINER=motor-service-app

REM Check arguments
if "%1"=="" goto help
if "%1"=="help" goto help
if "%1"=="build" goto build
if "%1"=="start" goto start
if "%1"=="stop" goto stop
if "%1"=="restart" goto restart
if "%1"=="status" goto status
if "%1"=="logs" goto logs
if "%1"=="clean" goto clean
if "%1"=="deploy" goto deploy

:help
echo ========================================
echo   %APP_NAME% - Deployment Script
echo ========================================
echo.
echo Usage: deploy.bat ^<command^>
echo.
echo Commands:
echo   deploy    - Build dan deploy aplikasi (full deployment)
echo   build     - Build Docker images saja
echo   start     - Jalankan aplikasi
echo   stop      - Hentikan aplikasi
echo   restart   - Restart aplikasi
echo   status    - Lihat status containers
echo   logs      - Lihat logs (follow mode)
echo   clean     - Hapus semua containers, volumes, dan images
echo   help      - Tampilkan bantuan ini
echo.
echo Contoh:
echo   deploy.bat deploy      # Full deployment
echo   deploy.bat status      # Cek status
echo   deploy.bat logs        # Lihat logs
echo.
goto end

:check_docker
docker --version >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Docker tidak terinstall!
    exit /b 1
)

docker compose version >nul 2>&1
if %errorlevel% neq 0 (
    docker-compose --version >nul 2>&1
    if %errorlevel% neq 0 (
        echo [ERROR] Docker Compose tidak terinstall!
        exit /b 1
    )
    set COMPOSE_CMD=docker-compose
) else (
    set COMPOSE_CMD=docker compose
)

echo [SUCCESS] Docker dan Docker Compose tersedia
goto end

:build
call :check_docker
echo [INFO] Membangun Docker images...
%COMPOSE_CMD% -f %COMPOSE_FILE% build --no-cache
if %errorlevel% neq 0 (
    echo [ERROR] Build gagal!
    exit /b 1
)
echo [SUCCESS] Docker images berhasil dibangun
goto end

:start
call :check_docker
echo [INFO] Menjalankan aplikasi...
%COMPOSE_CMD% -f %COMPOSE_FILE% up -d
if %errorlevel% neq 0 (
    echo [ERROR] Start gagal!
    exit /b 1
)
echo [SUCCESS] Aplikasi berjalan di background
goto end

:stop
call :check_docker
echo [INFO] Menghentikan aplikasi...
%COMPOSE_CMD% -f %COMPOSE_FILE% down
echo [SUCCESS] Aplikasi dihentikan
goto end

:restart
call :stop
call :start
echo [SUCCESS] Aplikasi berhasil direstart
goto end

:status
call :check_docker
echo [INFO] Status containers:
echo.
%COMPOSE_CMD% -f %COMPOSE_FILE% ps
goto end

:logs
call :check_docker
echo [INFO] Menampilkan logs...
%COMPOSE_CMD% -f %COMPOSE_FILE% logs -f
goto end

:clean
call :check_docker
echo [WARNING] Menghapus semua containers, volumes, dan images...
set /p confirm=Apakah Anda yakin? (y/N): 
if /i "%confirm%"=="y" (
    %COMPOSE_CMD% -f %COMPOSE_FILE% down -v --rmi local
    echo [SUCCESS] Sem resources berhasil dibersihkan
) else (
    echo [INFO] Operasi dibatalkan
)
goto end

:deploy
call :check_docker
echo [INFO] ===== DEPLOYMENT APP %APP_NAME% =====
echo.
call :build
call :start
echo.
echo [INFO] Menunggu database siap...
timeout /t 10 /nobreak >nul
echo.
echo [SUCCESS] ===== DEPLOYMENT SELESAI =====
echo.
echo [INFO] Aplikasi dapat diakses di: http://localhost:8080
echo [INFO] Database dapat diakses di: localhost:3306
echo.
echo [INFO] Gunakan 'deploy.bat logs' untuk melihat logs
echo [INFO] Gunakan 'deploy.bat status' untuk melihat status
goto end

:end
endlocal
