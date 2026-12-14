# Dashboard Admin GriyaGata - Quick Start

## 🚀 Akses Dashboard

```
URL: http://localhost:8080/admin
atau http://localhost:8080/admin/dashboard
```

## 🔐 Login terlebih dahulu

```
Email: admin@griyagata.com
Password: admin123
```

## 📊 Fitur Dashboard

### 1. **Card Statistik**
- Total User (semua roles)
- Total Pendapatan (semua income)
- Total Pengeluaran (semua expense)
- Keuntungan Bersih (income - expense)

### 2. **User Breakdown**
- Mini cards untuk: Admin, Agen, Pemilik, Pembeli
- Dengan icons dan gradient colors

### 3. **Grafik Pendapatan Mingguan**
- Chart.js line chart
- 7 hari terakhir
- Real-time data dari database
- Format currency (Rp)

### 4. **Distribusi User**
- Pie/Doughnut chart
- Breakdown per role
- Color coding yang berbeda

### 5. **Tabel Transaksi Terbaru**
- 5 transaksi terbaru
- Info: Type, Description, Amount, Date, Status
- Link ke halaman transaksi lengkap

## 🎨 Design Highlights

✨ **Modern & Clean UI**
- Gradient sidebar (dark blue)
- Responsive card layout
- Smooth animations & transitions
- Professional color scheme

📱 **Fully Responsive**
- Desktop (1200px+): Full layout
- Tablet (768px-1199px): Adjusted layout
- Mobile (< 768px): Sidebar overlay + hamburger menu

🔧 **Interactive Elements**
- Hover effects pada cards
- User menu dropdown
- Sidebar toggle button
- Notification bell icon

## 📁 File Structure

```
app/Controllers/
└── AdminController.php (method: dashboard())

app/Views/
└── admin/
    ├── layout.php (base layout)
    ├── dashboard.php (content)
    └── components/
        ├── navbar.php (top navigation)
        └── sidebar.php (left sidebar)

public/css/
└── admin-dashboard.css (styling)
```

## 🔄 Data Source

Semua data di-fetch real-time dari database:

| Data | Source |
|------|--------|
| Total Users | `users` table - COUNT |
| Users per Role | `users` table - WHERE role |
| Income/Expense | `transactions` table - SUM amount |
| Weekly Revenue | `transactions` table - 7 days aggregate |
| Recent Transactions | `transactions` table - ORDER BY created_at DESC LIMIT 5 |

## 🛠️ Customization

### Edit Warna Sidebar
```css
/* admin-dashboard.css */
.admin-sidebar {
    background: linear-gradient(180deg, YOUR_COLOR1 0%, YOUR_COLOR2 100%);
}
```

### Edit Menu Sidebar
```php
<!-- app/Views/admin/components/sidebar.php -->
<li>
    <a href="<?= base_url('/admin/custom-menu') ?>">
        <i class="fas fa-icon"></i>
        <span>Custom Menu</span>
    </a>
</li>
```

### Edit Card Statistik
```php
<!-- app/Views/admin/dashboard.php -->
<div class="stat-card stat-card-primary">
    <!-- Add new stat card here -->
</div>
```

## ⚙️ Database Setup

Pastikan migration sudah berjalan:

```bash
php spark migrate
```

Tables yang diperlukan:
- `users` - User data dengan role column
- `transactions` - Transaction data dengan type, amount, created_at
- `payments` - (optional) Payment data

## 🔐 Security Features

✅ Admin Filter - Proteksi route `/admin`
✅ Role Check - Hanya role 'admin' yang bisa akses
✅ Session Validation - Login requirement
✅ CSRF Protection - Pada semua form
✅ Input Validation - Pada setiap query

## 📈 Performance Optimization

1. **Database Queries**
   - Menggunakan selectSum() untuk aggregate functions
   - Efficient WHERE clauses
   - Single query per statistic

2. **Frontend Optimization**
   - CSS file: ~15KB (minified)
   - Chart.js CDN: ~50KB
   - Minimal JavaScript code
   - Responsive images

3. **Caching** (recommended untuk production)
   ```php
   $cache = cache();
   $totalUsers = $cache->remember('total_users', 3600, fn() => 
       $this->userModel->countAll()
   );
   ```

## 🐛 Troubleshooting

### Dashboard tidak muncul
```
1. Cek apakah sudah login dengan role admin
2. Verifikasi session: var_dump(session()->get());
3. Cek AdminFilter di Routes.php
```

### Chart tidak tampil
```
1. Cek Chart.js CDN di developer console
2. Verifikasi data: console.log(<?= json_encode($weeklyRevenue) ?>)
3. Check canvas element id
```

### Data statistik salah
```
1. Cek database: SELECT COUNT(*) FROM users;
2. Verifikasi query di AdminController::dashboard()
3. Cek apakah data sudah di-seed
```

## 📚 Documentation

Untuk dokumentasi lengkap, lihat:
- [ADMIN_DASHBOARD_GUIDE.md](ADMIN_DASHBOARD_GUIDE.md) - Full documentation
- [ADMIN_LOGIN_GUIDE.md](ADMIN_LOGIN_GUIDE.md) - Login system guide

## 🎯 Next Steps

1. ✅ Login ke admin panel
2. ✅ Lihat dashboard dengan statistik
3. ✅ Explore sidebar menu
4. ✅ Klik "Lihat Semua" untuk halaman transaksi
5. ✅ Customize sesuai kebutuhan

## 📞 Support

Jika ada masalah, cek:
- Browser console untuk JavaScript errors
- PHP error log untuk backend errors
- Database untuk data validity
- Network tab untuk API issues

---

**Dashboard Admin GriyaGata siap digunakan!** 🎉
