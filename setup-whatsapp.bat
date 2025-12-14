@echo off
echo ========================================
echo Setup WhatsApp Configuration
echo ========================================
echo.

set /p OWNER_NUMBER="Masukkan nomor WhatsApp owner (tanpa + atau 0): "

echo.
echo Menambahkan konfigurasi ke file .env...
echo.

REM Check if .env exists
if not exist .env (
    echo File .env tidak ditemukan!
    echo Silakan copy dari .env.example terlebih dahulu.
    pause
    exit /b 1
)

REM Check if WhatsApp config already exists
findstr /C:"WHATSAPP_API_URL" .env >nul
if %errorlevel% == 0 (
    echo Konfigurasi WhatsApp sudah ada di .env
    echo Silakan edit manual jika perlu update.
) else (
    echo. >> .env
    echo # WhatsApp Gateway Configuration (Fonnte) >> .env
    echo WHATSAPP_API_URL=https://api.fonnte.com >> .env
    echo WHATSAPP_API_TOKEN=B5kavtZeCyNFavh6ddyj >> .env
    echo WHATSAPP_OWNER_NUMBER=%OWNER_NUMBER% >> .env
    echo.
    echo Konfigurasi berhasil ditambahkan ke .env!
)

echo.
echo Konfigurasi yang ditambahkan:
echo WHATSAPP_API_URL=https://api.fonnte.com
echo WHATSAPP_API_TOKEN=B5kavtZeCyNFavh6ddyj
echo WHATSAPP_OWNER_NUMBER=%OWNER_NUMBER%
echo.
echo Jangan lupa clear config cache dengan:
echo php artisan config:clear
echo.
pause

