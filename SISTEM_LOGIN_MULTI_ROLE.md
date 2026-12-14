# Sistem Login Multi-Role GriyaGata

## Deskripsi
Sistem login terpadu yang mendukung 3 tipe pengguna dengan fitur dan akses berbeda:
1. **Pembeli** - Mencari, menyimpan, dan membandingkan properti
2. **Agen** - Mengelola katalog properti dan mempromosikan rumah
3. **Admin** - Mengelola sistem, akun, dan melihat laporan

## File yang Dibuat/Dimodifikasi

### 1. Views
- **`app/Views/login_multi_role.php`** - Form login dengan pilihan 3 role
  - Tab pilihan role (Pembeli, Agen, Admin)
  - Form login terpisah untuk setiap role
  - Tombol daftar akun baru
  - Opsi login dengan Google (belum implementasi)

### 2. Models
- **`app/Models/UserModel.php`** - Model user utama
  - Fields: username, email, phone, password, role, is_active
  - Methods: findByEmail(), findByUsername(), findActive()
  - Validasi untuk semua field

- **`app/Models/AgenModel.php`** - Model untuk agen properti
  - Fields: user_id, nama_agensi, nomor_lisensi, alamat, rating, dll
  - Methods: getAgenWithUser(), getAllAgenActive()

- **`app/Models/AdminModel.php`** - Model untuk admin sistem
  - Fields: user_id, nama_lengkap, posisi, level_akses, dll
  - Methods: getAdminWithUser(), getAllAdminActive(), getLoginHistory()

### 3. Routes (Perlu Ditambahkan)
```php
// Auth Routes
$routes->group('auth', function($routes) {
    $routes->post('login', 'AuthController::login');
    $routes->post('logout', 'AuthController::logout');
    $routes->post('register', 'AuthController::register');
});

// Admin Routes
$routes->group('admin', ['filter' => 'adminAuth'], function($routes) {
    $routes->get('/', 'AdminController::dashboard');
    $routes->post('login', 'AdminController::login');
    $routes->get('akun-agen', 'AdminController::listAgen');
    $routes->get('akun-pembeli', 'AdminController::listPembeli');
    $routes->get('laporan', 'AdminController::laporan');
});

// Agen Routes
$routes->group('agen', ['filter' => 'agenAuth'], function($routes) {
    $routes->get('dashboard', 'AgenController::dashboard');
    $routes->get('properti', 'AgenController::listProperti');
    $routes->post('properti/tambah', 'AgenController::tambahProperti');
    $routes->get('properti/edit/(:num)', 'AgenController::editProperti/$1');
    $routes->post('properti/update/(:num)', 'AgenController::updateProperti/$1');
});

// Pembeli Routes
$routes->group('pembeli', ['filter' => 'pembeliAuth'], function($routes) {
    $routes->get('dashboard', 'PembeliController::dashboard');
    $routes->get('favorit', 'PembeliController::favorit');
    $routes->post('favorit/tambah/(:num)', 'PembeliController::tambahFavorit/$1');
    $routes->get('keranjang', 'PembeliController::keranjang');
});
```

### 4. Controllers (Perlu Dibuat)

#### AuthController.php
- `login()` - Handle login untuk Pembeli & Agen
- `register()` - Handle registrasi pembeli & agen
- `logout()` - Handle logout

#### AdminController.php
- `login()` - Login admin dengan 2FA
- `dashboard()` - Tampilkan dashboard admin
- `listAgen()` - Lihat daftar semua agen yang login/aktif
- `listPembeli()` - Lihat daftar pembeli
- `laporan()` - Laporan statistik bisnis

#### AgenController.php
- `dashboard()` - Dashboard agen
- `listProperti()` - Daftar properti yang dikelola
- `tambahProperti()` - Form tambah properti baru
- `editProperti($id)` - Edit properti
- `updateProperti($id)` - Update properti

#### PembeliController.php
- `dashboard()` - Dashboard pembeli
- `favorit()` - Daftar properti favorit
- `tambahFavorit($id)` - Tambah properti ke favorit
- `keranjang()` - Lihat keranjang properti

### 5. Database Tables (Perlu Dibuat)

#### users
```sql
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(100) UNIQUE NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  phone VARCHAR(15),
  password VARCHAR(255) NOT NULL,
  role ENUM('pembeli', 'agen', 'admin') NOT NULL,
  is_active BOOLEAN DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

#### pembeli
```sql
CREATE TABLE pembeli (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  nama_lengkap VARCHAR(255),
  foto_profil VARCHAR(255),
  alamat TEXT,
  preferensi_lokasi VARCHAR(255),
  budget_min INT,
  budget_max INT,
  tipe_properti VARCHAR(100),
  status VARCHAR(50) DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);
```

#### agen
```sql
CREATE TABLE agen (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  nama_agensi VARCHAR(255) NOT NULL,
  nomor_lisensi VARCHAR(100) UNIQUE NOT NULL,
  alamat TEXT,
  telepon VARCHAR(15),
  foto_profil VARCHAR(255),
  deskripsi TEXT,
  rating DECIMAL(3,2) DEFAULT 0,
  jumlah_properti INT DEFAULT 0,
  status VARCHAR(50) DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);
```

#### admin
```sql
CREATE TABLE admin (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  nama_lengkap VARCHAR(255) NOT NULL,
  posisi VARCHAR(100),
  departemen VARCHAR(100),
  foto_profil VARCHAR(255),
  level_akses ENUM('super_admin', 'admin', 'moderator') DEFAULT 'admin',
  last_login TIMESTAMP,
  is_active BOOLEAN DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);
```

#### favorit
```sql
CREATE TABLE favorit (
  id INT PRIMARY KEY AUTO_INCREMENT,
  pembeli_id INT NOT NULL,
  properti_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pembeli_id) REFERENCES pembeli(id),
  FOREIGN KEY (properti_id) REFERENCES properti(id)
);
```

#### keranjang
```sql
CREATE TABLE keranjang (
  id INT PRIMARY KEY AUTO_INCREMENT,
  pembeli_id INT NOT NULL,
  properti_id INT NOT NULL,
  catatan TEXT,
  added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pembeli_id) REFERENCES pembeli(id),
  FOREIGN KEY (properti_id) REFERENCES properti(id)
);
```

## Fitur Masing-Masing Role

### 📌 Pembeli
- ✅ Mencari properti dengan filter lokasi, harga, tipe
- ✅ Melihat detail properti lengkap
- ✅ Menyimpan properti ke daftar favorit
- ✅ Menambahkan properti ke keranjang
- ✅ Membandingkan beberapa properti
- ✅ Menghubungi agen
- ✅ Melihat review properti

### 🏢 Agen
- ✅ Membuat & mengelola katalog properti
- ✅ Upload foto & video properti
- ✅ Mengatur harga dan promo
- ✅ Melihat lead/inquiry pembeli
- ✅ Analytics penjualan
- ✅ Rating & review dari pembeli
- ✅ Promosi properti ke berbagai channel

### 🛡️ Admin
- ✅ Melihat semua akun agen yang login/aktif
- ✅ Verifikasi dan approve agen baru
- ✅ Mengelola akun pembeli
- ✅ Moderasi properti & review
- ✅ Laporan statistik & analytics
- ✅ Manage featured properties
- ✅ Login dengan 2FA (Two-Factor Authentication)

## Status Implementasi
- ✅ UI Form Login Multi-Role (login_multi_role.php)
- ✅ Models (UserModel, AgenModel, AdminModel)
- ⏳ Controllers (Perlu dibuat)
- ⏳ Routes (Perlu ditambahkan di Routes.php)
- ⏳ Database Migrations
- ⏳ Authentication Filters
- ⏳ Dashboard untuk setiap role

## Langkah Berikutnya
1. Buat database tables sesuai struktur di atas
2. Buat AuthController untuk handle login & register
3. Buat AdminController untuk dashboard admin
4. Buat AgenController untuk dashboard agen
5. Buat PembeliController untuk dashboard pembeli
6. Buat Filters untuk authentikasi setiap role
7. Update Routes.php dengan routes yang diperlukan
