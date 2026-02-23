#!/bin/bash
# Start PHP Development Server

echo "Starting PHP server on http://localhost:8080..."
echo "Press Ctrl+C to stop"
echo ""

cd "$(dirname "$0")"
php -S localhost:8080

