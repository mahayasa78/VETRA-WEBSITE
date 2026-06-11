# 🤖 Panduan Setup Gemini AI untuk Chatbot VETRA

## Masalah Saat Ini
Chatbot VETRA sudah terintegrasi dengan Google Gemini AI, tetapi API key yang ada di file `.env` **tidak valid**. Oleh karena itu, chatbot menampilkan respons simulasi/fallback.

**API Key saat ini (TIDAK VALID):**
```
GEMINI_API_KEY=YOUR_API_KEY_HERE
```

## Format API Key yang Benar
API key Google Gemini yang valid seharusnya terlihat seperti ini:
```
AIzaSyXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX (39 karakter total)
```

Dimulai dengan **"AIzaSy"** diikuti dengan 33 karakter lagi.

---

## 🔧 Langkah-Langkah Mendapatkan API Key Google Gemini

### 1. Buka Google AI Studio
Kunjungi: **https://aistudio.google.com/**

### 2. Login dengan Akun Google
- Gunakan akun Google pribadi atau bisnis Anda
- Jika diminta, setujui Terms of Service

### 3. Buat API Key Baru
1. Klik tombol **"Get API Key"** di bagian atas
2. Atau buka langsung: **https://aistudio.google.com/app/apikey**
3. Klik **"Create API Key"**
4. Pilih project Google Cloud (atau buat project baru jika belum ada)
5. Tunggu beberapa detik hingga API key dibuat
6. **SALIN API KEY** yang muncul (hanya ditampilkan sekali!)

### 4. Simpan API Key dengan Aman
⚠️ **PENTING**: API key adalah rahasia, jangan share ke orang lain atau upload ke GitHub!

---

## 📝 Cara Update API Key di Project VETRA

### Opsi 1: Edit Manual File .env
1. Buka file `.env` di root project
2. Cari baris:
   ```
   GEMINI_API_KEY=YOUR_API_KEY_HERE
   ```
3. Ganti dengan API key baru Anda:
   ```
   GEMINI_API_KEY=AIzaSyXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
   ```
4. Simpan file `.env`

### Opsi 2: Gunakan Script PowerShell
Saya sudah buatkan script otomatis untuk Anda:

```powershell
.\update-gemini-key.bat
```

Script akan meminta Anda memasukkan API key baru dan otomatis update file `.env`.

---

## ✅ Cara Test Chatbot Setelah Update

### 1. Restart Laravel Server
Setelah mengubah `.env`, restart server:

```bash
# Stop server (Ctrl+C jika masih running)
# Lalu jalankan lagi:
php artisan serve
```

### 2. Test dari Browser
1. Login ke VETRA sebagai **user** (bukan admin/doctor/clinic)
2. Buka halaman Chatbot: `http://localhost:8000/chatbot`
3. Kirim pertanyaan test, misalnya:
   - "Bagaimana cara merawat kucing yang baru lahir?"
   - "Apa makanan yang cocok untuk anjing?"
4. Jika berhasil, chatbot akan memberikan jawaban dari AI (bukan respons fallback)

### 3. Test dari Postman/Thunder Client

**Request:**
```
POST http://localhost:8000/api/chatbot/ask
Headers:
  Authorization: Bearer YOUR_JWT_TOKEN
  Content-Type: application/json

Body:
{
  "question": "Apakah kucing saya perlu divaksin setiap tahun?"
}
```

**Response jika BERHASIL (dari AI):**
```json
{
  "answer": "Ya, vaksinasi tahunan sangat penting untuk kucing Anda. Vaksin membantu melindungi kucing dari berbagai penyakit berbahaya seperti panleukopenia, calicivirus, rhinotracheitis, dan rabies..."
}
```

**Response jika API Key SALAH (fallback):**
```json
{
  "answer": "Terima kasih atas pertanyaan Anda tentang: \"...\"\n\nSaat ini layanan AI chatbot sedang dalam pengembangan..."
}
```

---

## 🔍 Troubleshooting

### Problem: API Key Invalid / Quota Exceeded
**Solusi:**
- Pastikan API key disalin dengan benar (tidak ada spasi)
- Cek di Google AI Studio apakah API key masih aktif
- Pastikan project Google Cloud Anda memiliki billing enabled (untuk quota tinggi)
- Free tier Gemini: 60 requests per minute

### Problem: Error "Failed to parse dotenv file"
**Solusi:**
- Cek file `.env` tidak ada karakter aneh atau spasi ekstra
- Pastikan tidak ada baris kosong di tengah-tengah value
- Contoh SALAH: `GEMINI_API_KEY=AIzaSy ABC123` (ada spasi)
- Contoh BENAR: `GEMINI_API_KEY=AIzaSyABC123`

### Problem: Chatbot Tidak Merespons
**Solusi:**
1. Buka browser DevTools (F12)
2. Lihat Console untuk error
3. Lihat Network tab, cek response dari `/api/chatbot/ask`
4. Cek Laravel log: `storage/logs/laravel.log`

### Problem: Error 500 dari API
**Solusi:**
- Cek log Laravel: `storage/logs/laravel.log`
- Pastikan koneksi internet stabil (Gemini API online)
- Test API key dengan cURL:

```bash
curl "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=YOUR_API_KEY" \
-H 'Content-Type: application/json' \
-d '{"contents":[{"parts":[{"text":"test"}]}]}'
```

---

## 📚 Informasi Tambahan

### Model yang Digunakan
VETRA menggunakan **gemini-3.5-flash** yang cepat dan efisien untuk chatbot.

### System Prompt
Chatbot dikonfigurasi sebagai:
> "Anda adalah VETRA AI, asisten kesehatan hewan peliharaan yang ramah dan profesional..."

### Fitur Chatbot VETRA
✅ Menjawab pertanyaan kesehatan hewan peliharaan  
✅ Bahasa Indonesia  
✅ Menyimpan riwayat chat di localStorage  
✅ Quick questions untuk pertanyaan umum  
✅ Typing indicator saat AI berpikir  
✅ Responsive design  

### Batasan
- Hanya user dengan role `user` yang bisa akses chatbot
- Memerlukan JWT token untuk autentikasi
- Maksimal 1000 karakter per pertanyaan
- Timeout 30 detik per request

---

## 📞 Link Referensi

- **Google AI Studio**: https://aistudio.google.com/
- **Gemini API Docs**: https://ai.google.dev/docs
- **Pricing**: https://ai.google.dev/pricing (Free tier tersedia!)

---

**Dibuat oleh**: Kiro AI Assistant  
**Tanggal**: 10 Juni 2026  
**Project**: VETRA Veterinary Web Application
