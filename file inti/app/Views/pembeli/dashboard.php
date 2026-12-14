<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard Pembeli - GriyaGata'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-rumah123 { background-color: #1a438d; }
        .text-rumah123 { color: #1a438d; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-rumah123 text-white sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-8">
                    <a href="<?= base_url('/') ?>" class="flex items-center gap-2 group cursor-pointer hover:opacity-80 transition">
                        <div class="bg-white/20 p-2 rounded-lg group-hover:bg-white/40 transition-all">
                            <i class="fa-solid fa-house-chimney text-2xl"></i>
                        </div>
                        <span class="text-2xl font-extrabold tracking-tighter">GriyaGata</span>
                    </a>
                </div>
                
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-3 group">
                        <div class="flex items-center justify-center bg-white/10 p-2 rounded-2xl group-hover:bg-white/20 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-blue-200">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-lg font-medium text-blue-100"><?= session()->get('nama_lengkap') ?? session()->get('username') ?></span>
                            <span class="text-xs text-blue-200 capitalize"><?= session()->get('role') ?></span>
                        </div>
                        <a href="<?= base_url('auth/logout') ?>" class="ml-3 px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-lg text-xs font-bold transition-all">
                            Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <!-- Welcome Card -->
            <div class="md:col-span-3 bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl p-8 text-white shadow-lg">
                <h1 class="text-3xl md:text-4xl font-bold mb-2">Selamat Datang, <?= session()->get('username') ?>!</h1>
                <p class="text-blue-100">Kelola preferensi properti, favorit, dan keranjang belanja Anda di sini.</p>
            </div>

            <!-- Favorit Card -->
            <a href="<?= base_url('pembeli/favorit') ?>" class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-all border-l-4 border-blue-600">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Properti Favorit</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">0</h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                        <i class="fa-solid fa-heart text-xl"></i>
                    </div>
                </div>
                <p class="text-xs text-gray-600">Lihat properti favorit Anda</p>
            </a>

            <!-- Keranjang Card -->
            <a href="<?= base_url('pembeli/keranjang') ?>" class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-all border-l-4 border-orange-600">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Keranjang Belanja</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">0</h3>
                    </div>
                    <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600">
                        <i class="fa-solid fa-shopping-cart text-xl"></i>
                    </div>
                </div>
                <p class="text-xs text-gray-600">Lihat properti di keranjang</p>
            </a>

            <!-- Pencarian Card -->
            <a href="<?= base_url('pembeli/cari') ?>" class="bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-all border-l-4 border-green-600">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Pencarian Lanjutan</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">Aktif</h3>
                    </div>
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
                        <i class="fa-solid fa-magnifying-glass text-xl"></i>
                    </div>
                </div>
                <p class="text-xs text-gray-600">Cari properti dengan filter lanjutan</p>
            </a>
        </div>

        <!-- Recent Actions Section -->
        <div class="bg-white rounded-2xl p-8 shadow-md">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Aktivitas Terakhir</h2>
            <div class="text-center py-8">
                <i class="fa-solid fa-inbox text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-600">Belum ada aktivitas. Mulai cari properti impian Anda sekarang!</p>
            </div>
        </div>
    </div>

    <footer class="bg-gray-100 border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="text-center text-gray-600 text-sm">
                <p>&copy; 2026 GriyaGata. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>
</body>
</html>