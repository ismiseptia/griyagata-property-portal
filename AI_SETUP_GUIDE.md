# 📋 Panduan Setup Asisten AI GriyaGata

Dokumen ini menjelaskan cara mengonfigurasi dan menggunakan Asisten AI (berbasis Gemini API) di GriyaGata.

---

## 🔑 Langkah 1: Dapatkan API Key Gemini

### Option A: Menggunakan Google AI Studio (Gratis, Unlimited untuk testing)

1. Kunjungi: [https://aistudio.google.com/app/apikey](https://aistudio.google.com/app/apikey)
2. Klik **"Create API Key"** → Pilih **"Create API key in new project"**
3. Copy API key yang dibuat
4. **Jangan share key ini ke public!**

### Option B: Menggunakan Google Cloud Console (Production)

1. Buka [Google Cloud Console](https://console.cloud.google.com/)
2. Buat project baru atau pilih existing project
3. Aktifkan **Generative Language API**
4. Buat Service Account
5. Generate JSON key
6. Gunakan API key dari service account

**Pilihan A lebih mudah untuk testing, Pilihan B untuk production!**

---

## ⚙️ Langkah 2: Setup Environment Variable

### Di File `.env` (CodeIgniter 4)

Buka file `.env` di root project GriyaGata:

```env
# ============ AI CONFIGURATION ============
GEMINI_API_KEY=AIzaSyD...YOUR_ACTUAL_KEY_HERE...
# Contoh: GEMINI_API_KEY=AIzaSyDudoO2jQJkF-dYYDzDcf4sQtY8zjtdMD8
```

**PENTING:**
- ⚠️ **JANGAN hardcode API key di source code!**
- ⚠️ **Pastikan `.env` ada di `.gitignore`**
- ⚠️ **Setiap developer perlu set key mereka sendiri**

### Verifikasi Setup

Untuk memastikan setup benar, cek di `app/Controllers/AiController.php`:

```php
public function __construct()
{
    // Ambil API key dari .env file (AMAN)
    $this->apiKey = getenv('GEMINI_API_KEY');
    
    if (!$this->apiKey) {
        throw new \RuntimeException('GEMINI_API_KEY tidak ditemukan di environment variables');
    }
}
```

---

## 🚀 Langkah 3: Testing Asisten AI

### 1. Start Server CodeIgniter
```bash
php spark serve
```

### 2. Akses Asisten AI
- **URL**: `http://localhost:8080/asisten-ai`
- Atau klik tombol **"Asisten AI"** di halaman beranda

### 3. Test Chat
Coba tanyakan:
- "Rekomendasi rumah dengan budget 1 miliar di Mulyorejo"
- "Berapa cicilan KPR untuk rumah 2 miliar?"
- "Area mana yang cocok untuk investasi properti?"

---

## 📂 Struktur File dan Routes

### Controllers
- **`app/Controllers/AiController.php`** - Logic chat & Gemini API integration

### Views
- **`app/Views/asisten_ai.php`** - UI Chatbox

### Routes
- **GET `/asisten-ai`** → Tampilkan halaman chat
- **POST `/ai/chat`** → Terima pesan, proses ke Gemini, return JSON

```php
// app/Config/Routes.php
$routes->get('asisten-ai', 'AiController::index');
$routes->post('ai/chat', 'AiController::chat');
```

---

## 🎯 Fitur Asisten AI

### ✅ Yang Sudah Diimplementasikan

1. **Chat Interface Responsif**
   - Mobile-friendly UI dengan Tailwind CSS
   - Smooth animations dan typing indicators
   - Auto-scroll to latest message

2. **System Prompt Profesional**
   - AI diatur sebagai agen properti Surabaya
   - Pengetahuan tentang area, harga, KPR
   - Bahasa ramah & helpful

3. **Error Handling**
   - Validasi input (empty, terlalu panjang)
   - Error handling untuk API failure
   - User-friendly error messages

4. **Security**
   - API key di .env (tidak hardcoded)
   - CSRF protection (CodeIgniter default)
   - Input sanitization

### 🔮 Fitur yang Bisa Ditambahkan

1. **Chat History**
   - Simpan konversasi di database
   - Akses riwayat chat untuk user terdaftar

2. **Context Awareness**
   - Remember previous context dalam satu sesi
   - Conversation history context ke Gemini

3. **Suggestion Buttons**
   - Quick question templates
   - Predefined areas untuk quick select

4. **Multi-language Support**
   - English, Javanese, Sundanese
   - Auto-detect user language

5. **Analytics**
   - Track frequently asked questions
   - User satisfaction rating

---

## 🔌 API Integration Details

### Gemini API Endpoint

```
POST https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=YOUR_API_KEY
```

### Request Format

```json
{
  "contents": [
    {
      "parts": [
        {
          "text": "System prompt + user question"
        }
      ]
    }
  ],
  "generationConfig": {
    "temperature": 0.7,
    "maxOutputTokens": 800
  }
}
```

### Response Format

```json
{
  "candidates": [
    {
      "content": {
        "parts": [
          {
            "text": "AI response here..."
          }
        ]
      }
    }
  ]
}
```

---

## 💡 Tips Optimasi

### 1. System Prompt Tuning

Lokasi system prompt di `AiController.php`:

```php
private function getSystemPrompt()
{
    return <<<PROMPT
    Anda adalah Asisten AI profesional untuk GriyaGata...
    [Customize prompt di sini sesuai kebutuhan]
    PROMPT;
}
```

**Tips:**
- Semakin detail prompt, semakin baik response
- Berikan konteks area Surabaya yang jelas
- Set ekspektasi response format

### 2. Temperature & Token Settings

```php
"generationConfig" => [
    "temperature" => 0.7,        // 0-1, lebih tinggi = lebih creative
    "maxOutputTokens" => 800,    // Maksimal karakter response
    "topK" => 40,                // Diversity of choices
    "topP" => 0.95               // Nucleus sampling
]
```

**Rekomendasi untuk property advice:**
- `temperature`: 0.7 (balanced kreativitas & akurasi)
- `maxOutputTokens`: 800 (cukup detail, tidak terlalu panjang)

### 3. Rate Limiting

Jika banyak request, add rate limiting di `AiController`:

```php
// Add di awal chat() method
$cache = \Config\Services::cache();
$userId = session()->get('user_id') ?? ip_address();
$key = 'ai_chat_' . $userId;

if ($cache->get($key)) {
    return $this->response->setJSON([
        'status' => 'error',
        'jawaban' => 'Terlalu banyak request. Tunggu beberapa detik.'
    ]);
}

// Set 1 second cooldown
$cache->save($key, true, 1);
```

---

## 🐛 Troubleshooting

### Problem 1: "API key tidak ditemukan"
```
Error: GEMINI_API_KEY tidak ditemukan di environment variables
```

**Solusi:**
- Periksa file `.env` ada di root project
- Pastikan `GEMINI_API_KEY=...` tidak ada typo
- Restart server setelah edit `.env`

### Problem 2: "Konfigurasi API belum benar"
```
Error HTTP 400/401 dari Gemini API
```

**Solusi:**
- Verifikasi API key valid dan belum expired
- Pastikan API sudah aktif di Google Cloud
- Check rate limits (gratis unlimited, paid ada quota)

### Problem 3: "Timeout atau response lama"
```
cURL Error: Operation timed out after X seconds
```

**Solusi:**
- Periksa internet connection
- Reduce `maxOutputTokens` dari 800 ke 500
- Add caching untuk frequent questions

### Problem 4: "AI response tidak relevant"
```
AI jawab di luar konteks properti
```

**Solusi:**
- Improve system prompt dengan lebih banyak contoh
- Add follow-up filtering di controller
- Test dengan berbagai pertanyaan

---

## 📊 Monitoring & Logging

### Enable Logging

Di `app/Config/Logger.php`:

```php
public array $handlers = [
    'CodeIgniter\Log\Handlers\FileHandler' => [
        'handles' => ['critical', 'alert', 'emergency', 'error'],
    ],
];
```

### Log AI Errors

Di `AiController.php`:

```php
catch (\Exception $e) {
    log_message('error', 'AI Chat Error: ' . $e->getMessage());
    // ...
}
```

**Check logs:**
```bash
# tail logs di Windows PowerShell
Get-Content writable/logs/log-2025-05-14.log -Tail 50
```

---

## 📚 Resources

### Official Documentation
- [Google AI Studio](https://aistudio.google.com/)
- [Gemini API Docs](https://ai.google.dev/docs)
- [CodeIgniter 4 Docs](https://codeigniter.com/user_guide/intro/index.html)

### Useful Links
- [Tailwind CSS Docs](https://tailwindcss.com/docs)
- [jQuery AJAX](https://api.jquery.com/jquery.ajax/)
- [cURL Documentation](https://curl.se/docs/)

---

## ✅ Checklist Deployment

Sebelum go live:

- [ ] API key tersimpan di `.env` (tidak hardcoded)
- [ ] `.env` ada di `.gitignore`
- [ ] Test chat dengan berbagai pertanyaan
- [ ] Monitor API quota usage
- [ ] Set up error logging
- [ ] Add rate limiting jika perlu
- [ ] Test di mobile device
- [ ] Optimize system prompt
- [ ] Add monitoring/analytics
- [ ] Set up backup API provider jika perlu

---

## 🎓 Kesimpulan

Asisten AI GriyaGata siap membantu konsumen menemukan properti impian mereka! 🏠

Untuk pertanyaan atau issue, hubungi tim development.

---

**Last Updated:** May 14, 2025  
**Version:** 1.0  
**Maintained by:** GriyaGata Dev Team
