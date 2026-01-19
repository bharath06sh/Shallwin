#!/bin/bash

# Shallwin Graphics - Quick Setup Script for Linux/Mac

echo ""
echo "================================================"
echo " Shallwin Graphics - Setup Script"
echo "================================================"
echo ""

# Check if Python is installed
if ! command -v python3 &> /dev/null; then
    echo "ERROR: Python 3 is not installed"
    echo "Please install Python 3.8+ from https://www.python.org"
    exit 1
fi

echo "[1/4] Python found. Installing dependencies..."
pip3 install -r requirements.txt
if [ $? -ne 0 ]; then
    echo "ERROR: Failed to install dependencies"
    exit 1
fi

echo ""
echo "[2/4] Dependencies installed successfully!"
echo ""

echo "[3/4] Setting up environment..."
if [ ! -f .env ]; then
    cp .env.example .env
    echo "Created .env file - Please edit it with your database credentials"
fi

# Create uploads directory
mkdir -p static/uploads/designs

echo ""
echo "[4/4] Setup complete!"
echo ""
echo "================================================"
echo " NEXT STEPS:"
echo "================================================"
echo ""
echo "1. Edit .env file with your database details"
echo "2. Create MySQL database: 'shallwin_graphics'"
echo "3. Import schema: mysql -u root -p shallwin_graphics < database/schema.sql"
echo "4. Run: python3 app.py"
echo ""
echo "The app will run on http://localhost:5000"
echo ""
