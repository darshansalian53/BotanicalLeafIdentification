@echo off
REM Quick Start Script for Botanical Leaf Identification Frontend

echo.
echo ====================================
echo Botanical Leaf Identification
echo Quick Start
echo ====================================
echo.

REM Check if Docker is installed
docker --version >nul 2>&1
if errorlevel 1 (
    echo [ERROR] Docker is not installed!
    echo Please install Docker Desktop from: https://www.docker.com/products/docker-desktop
    pause
    exit /b 1
)

echo [OK] Docker is installed
echo.

REM Check if Docker daemon is running
docker ps >nul 2>&1
if errorlevel 1 (
    echo [WARNING] Docker daemon is not running!
    echo Please start Docker Desktop and run this script again.
    pause
    exit /b 1
)

echo [OK] Docker is running
echo.

REM Build and start containers
echo Starting Docker containers...
echo.

docker-compose up --build

echo.
echo ====================================
echo Application is running!
echo Access at: http://localhost:8000
echo ====================================
echo.
pause
