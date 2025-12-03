#!/bin/bash

# Kiểm tra PHP có được cài đặt không
if ! command -v php &> /dev/null; then
    echo "========================================"
    echo "  ERROR: PHP not found!"
    echo "========================================"
    echo ""
    echo "PHP is required to run this application."
    echo ""
    echo "Please install PHP using one of these methods:"
    echo ""
    echo "Ubuntu/Debian:"
    echo "  sudo apt-get update"
    echo "  sudo apt-get install php php-sqlite3"
    echo ""
    echo "macOS (using Homebrew):"
    echo "  brew install php"
    echo ""
    echo "Or download from: https://www.php.net/downloads.php"
    echo ""
    echo "========================================"
    exit 1
fi

echo "========================================"
echo "  Task Manager - Starting Server"
echo "========================================"
echo ""
echo "Running setup..."
php setup.php
echo ""
echo "Starting PHP server on http://localhost:8000"
echo ""
echo "Open your browser and go to: http://localhost:8000/frontend/index.php"
echo "Press Ctrl+C to stop the server"
echo ""
echo "========================================"
echo ""
php -S localhost:8000 -t .

