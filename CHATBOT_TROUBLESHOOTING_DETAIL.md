# 🔧 CHATBOT TROUBLESHOOTING - DETAIL

## ✅ YANG SUDAH DILAKUKAN

1. ✅ API Key sudah diganti ke format yang benar: `AIzaSy...`
2. ✅ API Key ada di file `.env` baris 78
3. ✅ Model name sudah diupdate: `gemini-3.5-flash` → `gemini-1.5-flash`
4. ✅ Logging detail sudah ditambahkan untuk debugging

---

## 🔍 LANGKAH DEBUGGING

### Step 1: Test API Key Langsung

Jalankan script test:

```bash
RUN-TEST-CHATBOT.bat
```

Atau manual:
```bash
php test-chatbot.php
```

**Output yang diharapkan:**
- ✅ API Key exists: YES
- ✅ HTTP Status: 200
- ✅ SUCCESS! AI Response: [respons dari AI]

**Jika ERROR:**
- Lihat error message dari Gemini API
- Catat HTTP status code
- Lihat error details

---

### Step 2: Restart Laravel Server

**PENTING**: Setelah mengubah `.env`, WAJIB restart server!

```bash
# Stop server (Ctrl+C jika masih running)

# Clear config cache
php artisan config:clear
php artisan cache:clear

# Start server lagi
php artisan serve
```

---

### Step 3: Test dari Browser

1. Login sebagai **user** (user@vetra.id / user123)
2. Buka: http://localhost:8000/chatbot
3. Buka Developer Console (F12)
4. Kirim pertanyaan test
5. Lihat:
   - **Console** untuk error JavaScript
   - **Network tab** → cari request `/api/chatbot/ask`
   - Lihat Response dari API

---

### Step 4: Cek Log Laravel

```bash
# Windows PowerShell
Get-Content storage/logs/laravel.log -Tail 100

# CMD
type storage\logs\laravel.log | more
```

Cari log dengan keyword:
- `Chatbot request received`
- `Gemini API response`
- `Chatbot error`

---

## 🐛 KEMUNGKINAN MASALAH

### Problem 1: API Key Invalid/Expired

**Gejala:**
- HTTP Status: 400 atau 403
- Error message: "API key not valid" atau "API key expired"

**Solusi:**
1. Buka: https://aistudio.google.com/app/apikey
2. Verify API key masih aktif
3. Atau buat API key baru
4. Update `.env` dengan key baru
5. Restart server

---

### Problem 2: Model Name Salah

**Gejala:**
- HTTP Status: 404
- Error message: "Model not found"

**Solusi:**
Model yang valid untuk Gemini API (per June 2026):
- `gemini-1.5-flash` ✅ (sudah diupdate)
- `gemini-1.5-pro` ✅ 
- `gemini-pro` ✅ (versi lama)

Kode sudah diupdate ke `gemini-1.5-flash`.

---

### Problem 3: Quota Exceeded

**Gejala:**
- HTTP Status: 429
- Error message: "Resource exhausted" atau "Quota exceeded"

**Solusi:**
- Free tier: 60 requests per minute
- Tunggu 1 menit lalu coba lagi
- Atau upgrade ke paid plan di Google Cloud Console

---

### Problem 4: .env Tidak Terbaca

**Gejala:**
- Log menunjukkan: `api_key_exists: false`
- Padahal API key ada di `.env`

**Solusi:**
```bash
# Clear config cache
php artisan config:clear
php artisan cache:clear

# Restart server
php artisan serve
```

---

### Problem 5: Server Belum Direstart

**Gejala:**
- Masih dapat respons fallback
- Padahal API key sudah benar

**Solusi:**
**WAJIB** restart Laravel server setelah ubah `.env`!

```bash
# Stop server: Ctrl+C
# Start lagi: php artisan serve
```

---

### Problem 6: CORS atau Network Error

**Gejala:**
- Browser console error: "CORS" atau "Network error"
- Request tidak sampai ke server

**Solusi:**
1. Cek koneksi internet
2. Cek firewall tidak block Laravel server
3. Cek Laravel server masih running
4. Test endpoint dengan Postman/Thunder Client

---

### Problem 7: JWT Token Invalid

**Gejala:**
- HTTP Status: 401
- Error: "Unauthorized" atau "Token invalid"

**Solusi:**
1. Logout dan login ulang
2. Clear localStorage:
   ```javascript
   localStorage.clear();
   ```
3. Login lagi sebagai user

---

## 📊 CHECKLIST DEBUG

Cek satu per satu:

- [ ] API key format benar (dimulai dengan `AIzaSy`)
- [ ] API key ada di `.env` baris 78
- [ ] File `.env` sudah disimpan
- [ ] Laravel server sudah direstart
- [ ] Config cache sudah di-clear
- [ ] Test script (`RUN-TEST-CHATBOT.bat`) menunjukkan SUCCESS
- [ ] Login sebagai user (bukan admin/doctor/clinic)
- [ ] Browser console tidak ada error
- [ ] Network request ke `/api/chatbot/ask` status 200
- [ ] Laravel log tidak ada error

---

## 🔬 DETAIL PERUBAHAN KODE

### Perubahan 1: Model Name

**Sebelum:**
```php
"https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent?key="
```

**Sesudah:**
```php
"https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key="
```

### Perubahan 2: Request Body

**Sebelum:**
```php
'contents' => [
    ['role' => 'user', 'parts' => [['text' => $prompt]]]
]
```

**Sesudah:**
```php
'contents' => [
    ['parts' => [['text' => $prompt]]]
]
```

Field `role` dihapus karena tidak diperlukan untuk user prompt.

### Perubahan 3: Logging

Ditambahkan logging detail di:
- Request received (+ API key check)
- API response (status + body)
- Success response
- Error handling

---

## 🧪 TEST MANUAL DENGAN POSTMAN

Jika masih error, test langsung dengan Postman:

### Request ke Laravel API

```
POST http://localhost:8000/api/chatbot/ask

Headers:
  Authorization: Bearer YOUR_JWT_TOKEN
  Content-Type: application/json
  Accept: application/json

Body (raw JSON):
{
  "question": "Bagaimana cara merawat kucing?"
}
```

### Request Langsung ke Gemini API

```
POST https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=AIzaSyDyZv6Blc5sInuGkBG8OeoR-AZPP-I4Tjs

Headers:
  Content-Type: application/json

Body (raw JSON):
{
  "contents": [
    {
      "parts": [
        {
          "text": "test"
        }
      ]
    }
  ],
  "generationConfig": {
    "temperature": 0.7,
    "maxOutputTokens": 1024
  }
}
```

Bandingkan response kedua request.

---

## 📝 CARA BACA LOG LARAVEL

Log akan menampilkan:

```
[2026-06-10 15:30:45] local.INFO: Chatbot request received
{
  "question": "Bagaimana cara merawat kucing?",
  "api_key_exists": true,
  "api_key_length": 39
}

[2026-06-10 15:30:47] local.INFO: Gemini API response
{
  "status": 200,
  "successful": true,
  "body": "{\"candidates\":[...]}"
}

[2026-06-10 15:30:47] local.INFO: Chatbot response sent successfully
```

**Jika error:**
```
[2026-06-10 15:30:47] local.ERROR: Gemini API request failed
{
  "status": 400,
  "body": "{\"error\":{\"code\":400,\"message\":\"API key not valid\"}}"
}
```

---

## 🆘 JIKA MASIH BELUM BERHASIL

Berikan informasi ini:

1. **Output dari**: `RUN-TEST-CHATBOT.bat`
2. **HTTP Status** dari test script
3. **Error message** dari Gemini API (jika ada)
4. **Log Laravel** (last 50 lines setelah test chatbot)
5. **Browser Console** error (jika ada)
6. **Network tab** response dari `/api/chatbot/ask`

Dengan informasi ini, saya bisa bantu troubleshoot lebih lanjut.

---

## 📞 RESOURCES

- **Google AI Studio**: https://aistudio.google.com/
- **Gemini API Docs**: https://ai.google.dev/docs
- **Model List**: https://ai.google.dev/models/gemini
- **Troubleshooting Guide**: https://ai.google.dev/docs/troubleshooting

---

**Updated by**: Kiro AI Assistant  
**Date**: 10 Juni 2026  
**Status**: Debugging in progress
