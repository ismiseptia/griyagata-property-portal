# Panduan Sistem Login Admin GriyaGata

Dokumentasi lengkap untuk sistem login admin dengan keamanan Bcrypt di CodeIgniter 4.

## Daftar Isi
1. [Ringkasan Fitur](#ringkasan-fitur)
2. [Instalasi dan Setup](#instalasi-dan-setup)
3. [Kredensial Default](#kredensial-default)
4. [Struktur File](#struktur-file)
5. [Cara Penggunaan](#cara-penggunaan)
6. [Keamanan](#keamanan)

---

## Ringkasan Fitur

✅ **Autentikasi Bcrypt** - Password di-hash menggunakan PASSWORD_BCRYPT
✅ **Multi-Role** - Mendukung role: admin, agen, owner, pembeli
✅ **Admin Filter** - Proteksi folder `/admin` dari akses unauthorized
✅ **Responsive Login UI** - Interface login yang indah dan mobile-friendly
✅ **Session Management** - Manajemen session yang aman
✅ **Database Migration** - Schema database otomatis dengan migration

---

## Instalasi dan Setup

### 1. Jalankan Migration

```bash
php spark migrate
```

Ini akan membuat tabel `users` dengan struktur:
- `id` (INT, Primary Key)
- `name` (VARCHAR 255)
- `email` (VARCHAR 255, Unique)
- `password` (VARCHAR 255 - Bcrypt hashed)
- `role` (ENUM: admin, agen, owner, pembeli)
- `phone` (VARCHAR 20, nullable)
- `address` (TEXT, nullable)
- `is_active` (TINYINT, default 1)
- `created_at`, `updated_at` (Timestamps)

### 2. Jalankan Seeder (Opsional)

Untuk menambahkan user default:

```bash
php spark db:seed UserSeeder
```

**User default yang akan dibuat:**
- Admin: email `admin@griyagata.com`, password `admin123`
- Test Admin: email `test@griyagata.com`, password `password123`
- Agen: email `agen@griyagata.com`, password `agen123`
- Owner: email `owner@griyagata.com`, password `owner123`
- Pembeli: email `pembeli@griyagata.com`, password `pembeli123`

### 3. Verifikasi File yang Dibuat

Pastikan file-file berikut sudah ada:
- ✅ Migration: `app/Database/Migrations/2024-05-18-000001_CreateUsersTable.php`
- ✅ Controller: `app/Controllers/AuthController.php` (updated)
- ✅ Filter: `app/Filters/AdminFilter.php`
- ✅ View: `app/Views/admin_login.php` (updated)
- ✅ Routes: `app/Config/Routes.php` (updated)
- ✅ Filters Config: `app/Config/Filters.php` (updated)

---

## Kredensial Default

| Email | Password | Role |
|-------|----------|------|
| admin@griyagata.com | admin123 | Admin |
| test@griyagata.com | password123 | Admin |
| agen@griyagata.com | agen123 | Agen |
| owner@griyagata.com | owner123 | Owner |
| pembeli@griyagata.com | pembeli123 | Pembeli |

⚠️ **PENTING:** Ubah password admin default setelah login pertama kali!

---

## Struktur File

### Migration File
```
app/Database/Migrations/2024-05-18-000001_CreateUsersTable.php
```
Mendefinisikan struktur tabel `users` dengan field-field yang diperlukan.

### AuthController
```
app/Controllers/AuthController.php
```
**Methods:**
- `login()` - Tampilkan halaman login
- `processLogin()` - Proses login dengan verifikasi Bcrypt
- `logout()` - Logout user
- `register()` - Register user baru (admin only)
- `processRegister()` - Proses register

### AdminFilter
```
app/Filters/AdminFilter.php
```
Filter yang melindungi semua route `/admin` agar hanya bisa diakses oleh user yang:
1. Sudah login (session `isLoggedIn` = true)
2. Memiliki role `admin` (session `user_role` = 'admin')

### Login View
```
app/Views/admin_login.php
```
UI login yang responsif dengan:
- Bootstrap 5 styling
- Font Awesome icons
- Password toggle visibility
- Error & success messages
- Mobile-friendly design

### Routes Configuration
```
app/Config/Routes.php
```
Route yang ditambahkan:
```php
// Login routes
$routes->post('auth/process-login', 'AuthController::processLogin');

// Admin routes dengan filter
$routes->group('admin', ['filter' => 'admin'], function($routes) {
    // ... semua route admin di-proteksi
});
```

### Filters Configuration
```
app/Config/Filters.php
```
Alias filter yang ditambahkan:
```php
'admin' => \App\Filters\AdminFilter::class,
```

---

## Cara Penggunaan

### Login ke Admin Panel

1. **Akses URL:** `http://yoursite.com/auth/login`
2. **Masukkan Email:** admin@griyagata.com
3. **Masukkan Password:** admin123
4. **Klik "Login"**
5. **Redirect ke:** `/admin` (dashboard admin)

### Logout

User admin dapat logout dengan:
- Klik menu logout (jika ada di dashboard)
- Akses: `http://yoursite.com/auth/logout`

### Perlindungan Route /admin

Setiap route yang dimulai dengan `/admin` dilindungi oleh `AdminFilter`. Jika user:
- **Belum login** → Redirect ke `/auth/login` dengan pesan "Silakan login terlebih dahulu"
- **Login tapi bukan admin** → Redirect ke `/` dengan pesan "Anda tidak memiliki akses admin"

---

## Keamanan

### 1. Password Hashing
- Semua password menggunakan **PASSWORD_BCRYPT**
- Password di-hash dengan cost 10 (default)
- Tidak ada password yang disimpan dalam plain text

### 2. Verifikasi Password
```php
password_verify($inputPassword, $hashedPassword)
```

### 3. Session Management
Setiap login set session:
```php
[
    'user_id' => $user['id'],
    'user_email' => $user['email'],
    'user_name' => $user['name'],
    'user_role' => $user['role'],
    'isLoggedIn' => true,
]
```

### 4. Admin Filter
Filter mengecek:
- Session `isLoggedIn` = true
- Session `user_role` = 'admin'

### 5. CSRF Protection
Form login dilindungi CSRF token:
```php
<?= csrf_field() ?>
```

### 6. Email Unique Constraint
Database memiliki constraint UNIQUE pada field `email` untuk mencegah duplikat.

---

## Menambahkan User Admin Baru

### Via Database (Manual)

```sql
INSERT INTO users (name, email, password, role, phone, address, is_active, created_at, updated_at)
VALUES (
    'Nama Admin',
    'admin_baru@griyagata.com',
    PASSWORD_HASH('password123', PASSWORD_BCRYPT),
    'admin',
    '08123456789',
    'Alamat Admin',
    1,
    NOW(),
    NOW()
);
```

### Via Register Controller (Dari Admin Panel)

Admin yang sudah login dapat menambah user baru melalui route:
```
POST /auth/process-register
```

dengan parameter:
- `name` - Nama lengkap
- `email` - Email (harus unique)
- `password` - Password minimum 6 karakter
- `password_confirm` - Konfirmasi password
- `role` - Role (admin/agen/owner/pembeli)

---

## Troubleshooting

### 1. Login Gagal "Email tidak ditemukan"
- Pastikan email benar
- Periksa data di database:
```sql
SELECT * FROM users WHERE email = 'admin@griyagata.com';
```

### 2. Login Gagal "Password salah"
- Pastikan password benar (case-sensitive)
- Cek apakah password sudah di-hash dengan Bcrypt
```php
// Verify password
password_verify('admin123', $hashedPassword); // should return true
```

### 3. Tidak bisa akses /admin
- Pastikan sudah login
- Cek session: `<?= print_r(session()->get()); ?>`
- Pastikan role = 'admin'
- Cek Filters.php terdaftar dengan benar

### 4. Migration Error
```bash
# Reset dan jalankan ulang
php spark migrate:refresh
php spark migrate
php spark db:seed UserSeeder
```

---

## Best Practices

1. **Ubah Password Default** setelah login pertama
2. **Backup Database** sebelum menjalankan migration
3. **Gunakan HTTPS** di production
4. **Validasi Input** pada setiap form
5. **Log Authentication** untuk audit trail
6. **Session Timeout** untuk keamanan lebih

---

## Referensi

- [CodeIgniter 4 Documentation](https://codeigniter4.github.io/)
- [PHP password_hash()](https://www.php.net/manual/en/function.password-hash.php)
- [PHP password_verify()](https://www.php.net/manual/en/function.password-verify.php)
- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.0/)

---

**Terakhir diupdate:** 18 Mei 2024
**Versi:** 1.0.0
