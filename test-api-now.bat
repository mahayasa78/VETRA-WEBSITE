@echo off
echo Testing Gemini API...
curl -X POST "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent?key=AIzaSyDyZv6Blc5sInuGkBG8OeoR-AZPP-I4Tjs" ^
-H "Content-Type: application/json" ^
-d "{\"contents\":[{\"parts\":[{\"text\":\"test\"}]}]}"
echo.
pause
