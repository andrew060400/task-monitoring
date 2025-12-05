#!/bin/bash

echo "========================================"
echo "Task Monitoring System - Quick Start"
echo "========================================"
echo ""

# Check if .env exists
if [ ! -f "backend-ci/.env" ]; then
    echo "[WARNING] .env file not found!"
    echo "Copying env to .env..."
    cp backend-ci/env backend-ci/.env
    echo ""
    echo "[IMPORTANT] Please edit backend-ci/.env with your database credentials!"
    echo ""
    read -p "Press Enter to continue..."
fi

# Check if vendor exists
if [ ! -d "backend-ci/vendor" ]; then
    echo "[WARNING] Dependencies not installed!"
    echo "Installing dependencies..."
    cd backend-ci
    composer install
    cd ..
    echo ""
fi

echo "Starting servers..."
echo ""

# Start CI4 Server
echo "[1/2] Starting CI4 Server on http://localhost:8082..."
cd backend-ci
php spark serve &
CI4_PID=$!
cd ..

sleep 3

# Start WebSocket Server
echo "[2/2] Starting WebSocket Server on ws://localhost:8082..."
cd backend-ci
php spark websocket:serve &
WS_PID=$!
cd ..

sleep 2

echo ""
echo "========================================"
echo "Servers started successfully!"
echo "========================================"
echo ""
echo "CI4 Server:     http://localhost:8082"
echo "WebSocket:      ws://localhost:8082"
echo "PIDs:           CI4=$CI4_PID, WS=$WS_PID"
echo ""
echo "Open your browser and go to: http://localhost:8082"
echo ""
echo "Press Ctrl+C to stop all servers"
echo ""

# Wait for interrupt
trap "echo ''; echo 'Stopping servers...'; kill $CI4_PID $WS_PID 2>/dev/null; exit" INT
wait

