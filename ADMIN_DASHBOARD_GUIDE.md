# Panduan Dashboard Admin GriyaGata

Dokumentasi lengkap untuk Dashboard Admin modern dengan statistik dan grafik interaktif menggunakan Chart.js.

## Daftar Isi
1. [Ringkasan Fitur](#ringkasan-fitur)
2. [Struktur File](#struktur-file)
3. [Setup & Instalasi](#setup--instalasi)
4. [Cara Penggunaan](#cara-penggunaan)
5. [Fitur-Fitur Detail](#fitur-fitur-detail)
6. [Customization](#customization)

---

## Ringkasan Fitur

✅ **Layout Responsif** - Sidebar & navbar yang mobile-friendly
✅ **Card Statistik** - Total Users, Pendapatan, Pengeluaran, Keuntungan
✅ **Breakdown User** - Statistik per role (Admin, Agen, Pemilik, Pembeli)
✅ **Grafik Mingguan** - Chart.js line chart untuk pendapatan 7 hari terakhir
✅ **Pie Chart** - Distribusi user berdasarkan role
✅ **Tabel Transaksi** - 5 transaksi terbaru dengan informasi lengkap
✅ **Design Modern** - Gradient, shadow, dan animasi smooth
✅ **Dark Sidebar** - Sidebar gelap dengan menu yang intuitif
✅ **User Menu** - Dropdown menu untuk logout dan settings

---

## Struktur File

```
app/
├── Controllers/
│   └── AdminController.php (updated dengan method dashboard())
├── Views/
│   └── admin/
│       ├── layout.php (base layout)
│       ├── dashboard.php (dashboard content)
│       └── components/
│           ├── navbar.php (navbar component)
│           └── sidebar.php (sidebar component)
└── Database/
    └── Migrations/
        └── 2024-05-18-000001_CreateUsersTable.php

public/
└── css/
    └── admin-dashboard.css (stylesheet lengkap)
```

---

## Setup & Instalasi

### 1. Database Migration

Pastikan migration sudah berjalan (sebelumnya sudah dibuat):

```bash
php spark migrate
```

Tabel yang diperlukan:
- `users` - User dengan role
- `transactions` - Data transaksi
- `payments` - Data pembayaran (optional)

### 2. Seed Data (Optional)

Untuk menambah data dummy:

```bash
php spark db:seed UserSeeder
```

### 3. Akses Dashboard

URL: `http://localhost:8080/admin`

**Login terlebih dahulu dengan:**
- Email: admin@griyagata.com
- Password: admin123

---

## Cara Penggunaan

### Dashboard URL

```
GET /admin
GET /admin/dashboard
```

Keduanya akan menampilkan halaman dashboard yang sama.

### Struktur Halaman

**1. Header Section**
- Judul dashboard
- Welcome message dengan nama user

**2. Statistics Cards (Row 1)**
- **Total User**: Jumlah semua user
- **Total Pendapatan**: Jumlah semua income
- **Total Pengeluaran**: Jumlah semua expense
- **Keuntungan Bersih**: Income - Expense

**3. User Breakdown Cards (Row 2)**
- **Admin**: Jumlah admin
- **Agen**: Jumlah agen
- **Pemilik**: Jumlah pemilik properti
- **Pembeli**: Jumlah pembeli

**4. Charts Section**
- **Weekly Revenue Chart** (80% width): Grafik pendapatan 7 hari terakhir
- **User Distribution Chart** (20% width): Pie chart distribusi user per role

**5. Recent Transactions Table**
- Menampilkan 5 transaksi terbaru
- Informasi: ID, Type, Description, Amount, Date, Status
- Link "Lihat Semua" untuk halaman transaksi lengkap

---

## Fitur-Fitur Detail

### 1. Card Statistik

Menampilkan 4 card statistik utama dengan:
- Icon bergradien
- Nilai statistik besar
- Label deskriptif
- Change indicator (arrow dan perubahan)
- Hover effect (translateY -5px)

```php
<div class="stat-card stat-card-primary">
    <div class="stat-icon">
        <i class="fas fa-users"></i>
    </div>
    <div class="stat-content">
        <p class="stat-label">Total User</p>
        <h3 class="stat-value"><?= $totalUsers ?></h3>
        <p class="stat-change">
            <i class="fas fa-arrow-up"></i> +<?= $todayUsers ?> hari ini
        </p>
    </div>
</div>
```

### 2. Mini Stat Cards

5 mini card untuk breakdown user per role:
- Gradient background per role
- Icon mini
- Label dan value
- Compact size (cocok untuk mobile)

### 3. Weekly Revenue Chart (Chart.js)

Line chart menampilkan pendapatan 7 hari terakhir:

```javascript
new Chart(weeklyCtx, {
    type: 'line',
    data: {
        labels: ['Mon', 'Tue', 'Wed', ...], // 7 hari terakhir
        datasets: [{
            label: 'Pendapatan',
            data: [1000000, 1500000, 2000000, ...],
            borderColor: '#667eea',
            backgroundColor: 'rgba(102, 126, 234, 0.1)',
            // ... config lainnya
        }]
    }
});
```

**Fitur:**
- Data real-time dari database
- Format currency (Rp)
- Smooth animation
- Responsive

### 4. User Distribution Chart

Pie/Doughnut chart menampilkan distribusi user:

```javascript
new Chart(distCtx, {
    type: 'doughnut',
    data: {
        labels: ['Admin', 'Agen', 'Pemilik', 'Pembeli'],
        datasets: [{
            data: [totalAdmins, totalAgents, totalOwners, totalBuyers],
            backgroundColor: ['#667eea', '#f5576c', '#4facfe', '#43e97b']
        }]
    }
});
```

### 5. Responsive Sidebar & Navbar

**Sidebar Features:**
- Fixed positioning (250px width)
- Smooth scroll
- Active menu indicator
- Hover effect dengan border highlight
- Menu items dengan icons

**Navbar Features:**
- Sticky positioning
- User menu dropdown
- Notification icon
- Responsive toggle button
- Clean styling

**Mobile Behavior:**
- Sidebar menjadi overlay saat < 768px
- Toggle button muncul
- Navbar text size di-reduce
- Sidebar closes saat click outside

---

## Customization

### 1. Mengubah Warna

Edit variabel CSS di `admin-dashboard.css`:

```css
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
    --success-color: #28a745;
    --danger-color: #dc3545;
    /* ... */
}
```

### 2. Menambah Menu Sidebar

Edit `app/Views/admin/components/sidebar.php`:

```php
<li>
    <a href="<?= base_url('/admin/new-menu') ?>">
        <i class="fas fa-star"></i>
        <span>Menu Baru</span>
    </a>
</li>
```

### 3. Menambah Card Statistik

Edit `app/Views/admin/dashboard.php`:

```php
<div class="col-lg-3 col-md-6 mb-3">
    <div class="stat-card stat-card-primary">
        <div class="stat-icon">
            <i class="fas fa-icon-name"></i>
        </div>
        <div class="stat-content">
            <p class="stat-label">Label</p>
            <h3 class="stat-value"><?= $value ?></h3>
        </div>
    </div>
</div>
```

### 4. Mengubah Data Source Chart

Di `AdminController::dashboard()`:

```php
// Ubah periode dari 7 hari menjadi 30 hari
private function getWeeklyRevenueData($days = 30)
{
    // ...
    for ($i = $days - 1; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        // ...
    }
}
```

---

## Data yang Ditampilkan

Semua data diambil dari database secara real-time:

### Total Users
```php
$totalUsers = $this->userModel->countAll();
```

### User per Role
```php
$totalAdmins = $this->userModel->where('role', 'admin')->countAllResults();
$totalAgents = $this->userModel->where('role', 'agen')->countAllResults();
$totalOwners = $this->userModel->where('role', 'owner')->countAllResults();
$totalBuyers = $this->userModel->where('role', 'pembeli')->countAllResults();
```

### Financial Data
```php
$totalIncome = $this->transactionModel->where('type', 'income')->selectSum('amount')->first()['amount'];
$totalExpense = $this->transactionModel->where('type', 'expense')->selectSum('amount')->first()['amount'];
$netProfit = $totalIncome - $totalExpense;
```

### Weekly Revenue
```php
// 7 hari terakhir dari database
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $revenue = $db->table('transactions')
        ->where('type', 'income')
        ->where('DATE(created_at)', $date)
        ->selectSum('amount')
        ->get()
        ->getRow();
}
```

### Recent Transactions
```php
$recentTransactions = $this->transactionModel
    ->orderBy('created_at', 'DESC')
    ->limit(5)
    ->findAll();
```

---

## Troubleshooting

### 1. Dashboard Tidak Muncul
- Pastikan sudah login dengan role admin
- Cek session: `<?= var_dump(session()->get()); ?>`
- Pastikan AdminFilter aktif di Routes

### 2. Chart Tidak Tampil
- Cek apakah Chart.js library sudah ter-load di browser console
- Verifikasi data yang dikirim ke frontend: `console.log(<?= json_encode($weeklyRevenue) ?>)`
- Pastikan canvas element memiliki id yang benar

### 3. Data Statistik Salah
- Cek database: `SELECT COUNT(*) FROM users WHERE role='admin';`
- Verifikasi query di AdminController
- Cek apakah data sudah ter-seed atau di-insert

### 4. Sidebar Tidak Responsive
- Cek CSS media queries
- Pastikan viewport meta tag ada di layout
- Test di browser DevTools mobile view

---

## Best Practices

1. **Caching** - Tambahkan cache untuk data yang jarang berubah:
```php
$cache = cache();
$totalUsers = $cache->remember('total_users', 3600, function() {
    return $this->userModel->countAll();
});
```

2. **Loading Performance** - Lazy load data besar:
```php
// Hanya ambil data yang dibutuhkan
$recentTransactions = $this->transactionModel
    ->select(['id', 'type', 'amount', 'description', 'created_at'])
    ->limit(5)
    ->findAll();
```

3. **Security** - Validasi setiap request:
```php
// AdminFilter sudah melakukan validasi
// Tambahkan role-based access untuk fitur tertentu
if (session()->get('user_role') !== 'admin') {
    throw new \CodeIgniter\Exceptions\PageNotFoundException();
}
```

4. **Monitoring** - Log setiap aktivitas admin:
```php
log_message('info', 'Admin ' . session()->get('user_email') . ' mengakses dashboard');
```

---

## Features yang Bisa Ditambahkan

- [ ] Export dashboard as PDF
- [ ] Custom date range untuk chart
- [ ] Real-time updates dengan WebSocket
- [ ] Email notifications
- [ ] Activity logs
- [ ] Advanced filtering
- [ ] Data export (CSV, Excel)
- [ ] Mobile app integration

---

## Referensi

- [Chart.js Documentation](https://www.chartjs.org/)
- [Bootstrap 5 Documentation](https://getbootstrap.com/)
- [CodeIgniter 4 Documentation](https://codeigniter4.github.io/)
- [Font Awesome Icons](https://fontawesome.com/)

---

**Terakhir diupdate:** 18 Mei 2026
**Versi:** 1.0.0
**Status:** Production Ready
