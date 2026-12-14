<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Upgrade Premium - GriyaGata' ?></title>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap');
        
        * { box-sizing: border-box; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #EEF4FF;
            color: #0F172A;
            scroll-behavior: smooth;
        }
        [x-cloak] { display: none !important; }

        .premium-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .premium-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(18, 61, 255, 0.1);
        }
    </style>
</head>
<body x-data="{ openLogin: <?= (isset($_GET['login']) || session()->getFlashdata('error')) ? 'true' : 'false' ?>, mobileMenuOpen: false, isLoggedIn: <?= session()->get('logged_in') ? 'true' : 'false' ?> }">

    <!-- Include Navbar -->
    <?= view('components/navbar') ?>

    <!-- Flash Alerts -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="max-w-7xl mx-auto px-4 pt-6">
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700 flex items-center gap-3 text-sm font-semibold shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-lg text-red-400"></i>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="max-w-7xl mx-auto px-4 pt-6">
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700 flex items-center gap-3 text-sm font-semibold shadow-sm">
                <i class="fa-solid fa-circle-check text-lg text-emerald-500"></i>
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        </div>
    <?php endif; ?>

    <main class="py-16 px-4 max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="px-4 py-1.5 bg-blue-100 text-blue-700 font-extrabold text-xs uppercase tracking-widest rounded-full">
                👑 GriyaGata Premium
            </span>
            <h1 class="text-4xl md:text-5xl font-black text-[#0F172A] tracking-tight mt-6 mb-4">
                Buka Hunian Impianmu Tanpa Batas
            </h1>
            <p class="text-[#475569] text-lg font-medium">
                <?= session()->getFlashdata('warning') ?? 'Upgrade akunmu ke Premium untuk melihat detail spesifikasi rumah secara lengkap, legalitas sertifikat, dan hubungi agen via WhatsApp secara instan.' ?>
            </p>
        </div>

        <!-- Pricing Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch mb-16">
            
            <!-- Premium Lite -->
            <div class="premium-card bg-white rounded-3xl p-8 border border-blue-100 flex flex-col justify-between shadow-md relative overflow-hidden">
                <div>
                    <span class="text-3xl mb-4 block">✨</span>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Premium Lite</h3>
                    <p class="text-slate-500 text-sm mb-6">Cocok untuk cari info 1-2 properti spesifik.</p>
                    
                    <div class="mb-8">
                        <span class="text-3xl font-black text-slate-900">Rp 150.000</span>
                        <span class="text-slate-400 text-xs font-semibold">/ 3 Hari</span>
                    </div>

                    <ul class="space-y-4 text-sm text-slate-600 mb-8 border-t border-slate-100 pt-6">
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            Buka detail spesifikasi 3 properti
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            Akses kontak agen WhatsApp
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            Kalkulator simulasi KPR
                        </li>
                    </ul>
                </div>
                
                <a href="<?= base_url('payment') ?>?package=premium_lite&amount=150000&type=upgrade<?= !empty($propertyId) ? '&property_id=' . esc($propertyId) : '' ?>" 
                   class="w-full text-center py-4 bg-slate-100 hover:bg-blue-50 hover:text-blue-700 text-slate-700 font-extrabold text-sm uppercase tracking-wider rounded-2xl transition duration-300">
                    Upgrade Sekarang
                </a>
            </div>

            <!-- Premium Pro (Most Popular) -->
            <div class="premium-card bg-white rounded-3xl p-8 border-2 border-blue-600 flex flex-col justify-between shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 bg-blue-600 text-white font-black text-[10px] uppercase tracking-widest px-6 py-2 rounded-bl-2xl">
                    Paling Populer
                </div>
                <div>
                    <span class="text-3xl mb-4 block">💎</span>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Premium Pro</h3>
                    <p class="text-slate-500 text-sm mb-6">Pilihan terbaik untuk pencari hunian aktif di Surabaya.</p>
                    
                    <div class="mb-8">
                        <span class="text-3xl font-black text-slate-900">Rp 350.000</span>
                        <span class="text-slate-400 text-xs font-semibold">/ 30 Hari</span>
                    </div>

                    <ul class="space-y-4 text-sm text-slate-600 mb-8 border-t border-slate-100 pt-6">
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            Buka detail <strong>UNLIMITED</strong> properti
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            Akses langsung WhatsApp agen
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            Rekomendasi prioritas promo eksklusif
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            Layanan konsultasi properti AI
                        </li>
                    </ul>
                </div>
                
                <a href="<?= base_url('payment') ?>?package=premium_pro&amount=350000&type=upgrade<?= !empty($propertyId) ? '&property_id=' . esc($propertyId) : '' ?>" 
                   class="w-full text-center py-4 text-white font-extrabold text-sm uppercase tracking-wider rounded-2xl shadow-lg transition duration-300 flex items-center justify-center gap-2"
                   style="background: linear-gradient(135deg, #123DFF, #4F7DFF); box-shadow: 0 4px 14px rgba(18,61,255,0.25);">
                    Upgrade Sekarang <i class="fa-solid fa-gem text-xs"></i>
                </a>
            </div>

            <!-- Premium Ultimate -->
            <div class="premium-card bg-white rounded-3xl p-8 border border-blue-100 flex flex-col justify-between shadow-md relative overflow-hidden">
                <div>
                    <span class="text-3xl mb-4 block">👑</span>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Premium Ultimate</h3>
                    <p class="text-slate-500 text-sm mb-6">Sempurna untuk investor & pencari properti serius.</p>
                    
                    <div class="mb-8">
                        <span class="text-3xl font-black text-slate-900">Rp 600.000</span>
                        <span class="text-slate-400 text-xs font-semibold">/ 90 Hari</span>
                    </div>

                    <ul class="space-y-4 text-sm text-slate-600 mb-8 border-t border-slate-100 pt-6">
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            Buka detail <strong>UNLIMITED</strong> properti
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            Akses VIP Hubungi WhatsApp Agen
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            Prioritas pendampingan survey fisik
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                            Customer Support prioritas 24/7
                        </li>
                    </ul>
                </div>
                
                <a href="<?= base_url('payment') ?>?package=premium_ultimate&amount=600000&type=upgrade<?= !empty($propertyId) ? '&property_id=' . esc($propertyId) : '' ?>" 
                   class="w-full text-center py-4 bg-slate-100 hover:bg-blue-50 hover:text-blue-700 text-slate-700 font-extrabold text-sm uppercase tracking-wider rounded-2xl transition duration-300">
                    Upgrade Sekarang
                </a>
            </div>

        </div>

        <!-- Back Button -->
        <div class="text-center">
            <a href="<?= base_url('properti') ?>" class="inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 font-bold transition">
                <i class="fa-solid fa-arrow-left text-sm"></i> Kembali ke Katalog Properti
            </a>
        </div>
    </main>

    <!-- Include Footer -->
    <?= view('components/footer') ?>

    <!-- Include Login Modal Component to make login modal operational if they trigger it in navbar -->
    <?= view('login_modal') ?>

</body>
</html>
