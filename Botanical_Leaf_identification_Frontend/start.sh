#!/bin/bash

# Quick Start Script for Botanical Leaf Identification Frontend

echo ""
echo "===================================="
echo "Botanical Leaf Identification"
echo "Quick Start"
echo "===================================="
echo ""

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo "[ERROR] Docker is not installed!"
    echo "Please install Docker Desktop from: https://www.docker.com/products/docker-desktop"
    exit 1
fi

echo "[OK] Docker is installed"
echo ""

# Check if Docker daemon is running
if ! docker ps &> /dev/null; then
    echo "[WARNING] Docker daemon is not running!"
    echo "Please start Docker and run this script again."
    exit 1
fi

echo "[OK] Docker is running"
echo ""

# Build and start containers
echo "Starting Docker containers..."
echo ""

docker-compose up --build

echo ""
echo "===================================="
echo "Application is running!"
echo "Access at: http://localhost:8000"
echo "===================================="
echo ""
