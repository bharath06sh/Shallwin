@echo off
REM Shallwin Graphics - Quick Setup Script for Windows

echo.
echo ================================================
echo  Shallwin Graphics - Setup Script
echo ================================================
echo.

REM Check if Python is installed
python --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Python is not installed or not in PATH
    echo Please install Python 3.8+ from https://www.python.org
    pause
    exit /b 1
)

echo [1/4] Python found. Installing dependencies...
pip install -r requirements.txt
if %errorlevel% neq 0 (
    echo ERROR: Failed to install dependencies
    pause
    exit /b 1
)

echo.
echo [2/4] Dependencies installed successfully!
echo.

echo [3/4] Setting up environment...
if not exist .env (
    copy .env.example .env
    echo Created .env file - Please edit it with your database credentials
)

echo.
echo [4/4] Setup complete!
echo.
echo ================================================
echo  NEXT STEPS:
echo ================================================
echo.
echo 1. Edit .env file with your database details
echo 2. Create MySQL database: 'shallwin_graphics'
echo 3. Import schema: mysql -u root -p shallwin_graphics ^< database\schema.sql
echo 4. Run: python app.py
echo.
echo The app will run on http://localhost:5000
echo.
pause
