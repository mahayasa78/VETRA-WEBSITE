@echo off
chcp 65001 >nul
echo ================================================
echo   TEST GEMINI API KEY - VETRA
echo ================================================
echo.

REM Extract API key from .env file
for /f "tokens=2 delims==" %%a in ('findstr "^GEMINI_API_KEY=" .env') do set API_KEY=%%a

if "%API_KEY%"=="" (
    echo [ERROR] GEMINI_API_KEY tidak ditemukan di .env file!
    echo.
    echo Silakan tambahkan:
    echo GEMINI_API_KEY=your_api_key_here
    echo.
    pause
    exit /b 1
)

echo Current API Key: %API_KEY%
echo.
echo Validating format...

REM Check format
echo %API_KEY% | findstr /B "AIzaSy" >nul
if errorlevel 1 (
    echo ❌ INVALID FORMAT!
    echo.
    echo API Key Google Gemini harus dimulai dengan "AIzaSy"
    echo API Key Anda dimulai dengan: %API_KEY:~0,10%...
    echo.
    echo Ini bukan API key Gemini yang valid!
    echo.
    echo Solusi:
    echo 1. Buka: https://aistudio.google.com/app/apikey
    echo 2. Buat API key baru
    echo 3. Jalankan: update-gemini-key.bat
    echo.
    pause
    exit /b 1
) else (
    echo ✓ Format looks correct (starts with AIzaSy)
)

echo.
echo Testing connection to Gemini API...
echo (This may take a few seconds...)
echo.

REM Create temporary JSON file
echo {"contents":[{"parts":[{"text":"test"}]}]} > test-request.json

REM Test API with curl
curl -s -X POST "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent?key=%API_KEY%" ^
-H "Content-Type: application/json" ^
-d @test-request.json > test-response.json

REM Check response
findstr "candidates" test-response.json >nul
if errorlevel 1 (
    echo ❌ API TEST FAILED!
    echo.
    echo Response:
    type test-response.json
    echo.
    echo.
    echo Kemungkinan penyebab:
    echo 1. API Key salah atau expired
    echo 2. Tidak ada koneksi internet
    echo 3. Quota API habis
    echo 4. Model name salah
    echo.
    echo Cek detail di: CARA_SETUP_GEMINI_AI.md
) else (
    echo ✅ API TEST SUCCESS!
    echo.
    echo Gemini API Key berfungsi dengan baik!
    echo Chatbot VETRA siap digunakan.
    echo.
    echo Langkah selanjutnya:
    echo 1. Restart Laravel server jika sudah running
    echo 2. Login sebagai user
    echo 3. Buka /chatbot
    echo 4. Coba tanya sesuatu!
)

REM Cleanup
del test-request.json test-response.json >nul 2>&1

echo.
pause
