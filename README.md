# GriyaGata — Web-Based Property Portal & KPR Simulation System

Platform portal properti berbasis web untuk wilayah Surabaya yang menghubungkan pencari hunian dengan agen properti, dilengkapi simulasi KPR, keanggotaan premium, asisten AI, serta dashboard analitik keuangan.

## Tech Stack
- **Backend:** PHP 8.2+, CodeIgniter 4 (MVC Architecture)
- **Frontend:** HTML5, CSS3, Bootstrap 5, Tailwind CSS, JavaScript (ES6+), Chart.js
- **Database:** MySQL / MariaDB
- **Integrations:** Midtrans Payment Gateway, Google Gemini API

## Key Features
- **Multi-Role Authentication & Security:** Login/registrasi terproteksi role & filter dengan hashing password serta proteksi CSRF/XSS.
- **Property Catalog & Filter:** Pencarian properti berdasarkan lokasi, kata kunci, dan rentang harga.
- **KPR Mortgage Calculator:** Simulasi angsuran KPR dengan pilihan bank, DP, dan tenor serta fitur unduh hasil.
- **Premium Membership & Payment:** Alur upgrade akun premium terintegrasi Midtrans untuk membuka detail properti.
- **AI Property Assistant:** Chatbot interaktif berbasis Gemini API untuk tanya jawab properti dan KPR.
- **Admin Dashboard:** Manajemen CRUD properti, rekapitulasi transaksi, dan visualisasi grafik dengan Chart.js.

## How to Run Locally
1. Clone repository ini dan instal dependensi PHP melalui Composer:
   ```bash
   composer install
   ```
2. Salin file konfigurasi lingkungan (env ke .env), lalu sesuaikan app.baseURL, kredensial database (griyagatanew), serta API key Midtrans dan Google Gemini.
3. Import file SQL database (griyagatanew.sql) ke MySQL/MariaDB melalui phpMyAdmin atau CLI.
4. Jalankan server lokal CodeIgniter:
```Bash
php spark serve
```
5. Buka aplikasi melalui browser di http://localhost:8080.
