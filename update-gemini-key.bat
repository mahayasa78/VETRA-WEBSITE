@echo off
chcp 65001 >nul
echo ================================================
echo   UPDATE GEMINI API KEY - VETRA CHATBOT
echo ================================================
echo.
echo Panduan mendapatkan API Key:
echo 1. Buka: https://aistudio.google.com/app/apikey
echo 2. Login dengan akun Google
echo 3. Klik "Create API Key"
echo 4. Salin API key yang muncul
echo.
echo ================================================
echo.

set /p NEW_KEY="Masukkan Gemini API Key baru: "

if "%NEW_KEY%"=="" (
    echo.
    echo [ERROR] API Key tidak boleh kosong!
    echo.
    pause
    exit /b 1
)

echo.
echo Validating API key format...

REM Check if key starts with AIzaSy (typical Gemini key format)
echo %NEW_KEY% | findstr /B "AIzaSy" >nul
if errorlevel 1 (
    echo.
    echo [WARNING] API Key tidak dimulai dengan "AIzaSy"
    echo Apakah Anda yakin ini adalah Gemini API Key yang benar?
    set /p CONFIRM="Lanjutkan? (y/n): "
    if /i not "%CONFIRM%"=="y" (
        echo.
        echo Dibatalkan.
        pause
        exit /b 1
    )
)

echo.
echo Updating .env file...

REM Backup .env file first
copy .env .env.backup.%date:~-4,4%%date:~-10,2%%date:~-7,2%_%time:~0,2%%time:~3,2%%time:~6,2% >nul 2>&1
echo ✓ Backup created: .env.backup.*

REM Update the GEMINI_API_KEY in .env file
powershell -Command "(Get-Content .env) -replace '^GEMINI_API_KEY=.*', 'GEMINI_API_KEY=%NEW_KEY%' | Set-Content .env.tmp"
move /y .env.tmp .env >nul

echo ✓ .env file updated successfully!
echo.
echo ================================================
echo   UPDATE SELESAI!
echo ================================================
echo.
echo Langkah selanjutnya:
echo 1. Restart Laravel server (Ctrl+C lalu php artisan serve)
echo 2. Login sebagai user di browser
echo 3. Buka halaman Chatbot
echo 4. Test dengan bertanya sesuatu
echo.
echo Jika chatbot masih memberikan respons simulasi,
echo cek file CARA_SETUP_GEMINI_AI.md untuk troubleshooting.
echo.
pause
