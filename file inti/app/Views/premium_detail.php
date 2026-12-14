<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Detail Properti Premium 👑 | GriyaGata'; ?></title>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap');
        
        * { box-sizing: border-box; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #0A0E1A;
            color: #F8FAFC;
            scroll-behavior: smooth;
        }
        [x-cloak] { display: none !important; }

        /* Glassmorphism Premium Gold Card */
        .glass-card-gold {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(245, 158, 11, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .glass-card-gold:hover {
            border-color: rgba(245, 158, 11, 0.4);
            box-shadow: 0 16px 36px rgba(245, 158, 11, 0.1);
        }

        /* Decorative Blur Glow Blobs */
        .glow-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            pointer-events: none;
            z-index: 1;
            opacity: 0.3;
        }

        @keyframes float-slow {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-15px) scale(1.05); }
        }
        .animate-float {
            animation: float-slow 8s ease-in-out infinite;
        }
    </style>
</head>

<?php
// Formatting prices
$harga = $properti['harga'];
if ($harga >= 1000000000) {
    $hargaFormatted = 'Rp ' . number_format($harga / 1000000000, 2, ',', '.') . ' Milyar';
} else {
    $hargaFormatted = 'Rp ' . number_format($harga / 1000000, 0, ',', '.') . ' Juta';
}
$cicilanEstimasi = ($harga >= 1000000000) ? '~12 Jt/bln' : '~5 Jt/bln';

// Pre-generating gallery list
$subImages = [
    'https://images.unsplash.com/photo-1600585154340-be6199f7d009?auto=format&fit=crop&w=800&q=80',
    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80',
    'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?auto=format&fit=crop&w=800&q=80',
    'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80',
    'https://images.unsplash.com/photo-1600607687940-4e2a09615d2f?auto=format&fit=crop&w=800&q=80',
    'https://images.unsplash.com/photo-1600566753190-17f0bb2a6c3e?auto=format&fit=crop&w=800&q=80'
];
$mainImage = $properti['gambar'] ?? '';
$mainImageSrc = '';
if (!empty($mainImage) && $mainImage !== 'default.jpg') {
    if (filter_var($mainImage, FILTER_VALIDATE_URL)) {
        $mainImageSrc = $mainImage;
    } else {
        if (file_exists(FCPATH . 'uploads/properti/' . $mainImage)) {
            $mainImageSrc = base_url('uploads/properti/' . $mainImage);
        } elseif (file_exists(FCPATH . 'uploads/property_photos/' . $mainImage)) {
            $mainImageSrc = base_url('uploads/property_photos/' . $mainImage);
        } elseif (file_exists(FCPATH . 'uploads/' . $mainImage)) {
            $mainImageSrc = base_url('uploads/' . $mainImage);
        } else {
            $mainImageSrc = 'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=800&q=80';
        }
    }
} else {
    $mainImageSrc = 'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=800&q=80';
}

$gallery = [
    $mainImageSrc,
    $subImages[($properti['id'] * 1) % count($subImages)],
];

// WhatsApp URL generation
$linkWa = "https://wa.me/6282245902119?text=" . rawurlencode("Halo GriyaGata, saya tertarik dengan properti ini.");
?>

<body
    x-data="{
        mobileMenuOpen: false,
        activeImage: '<?= $gallery[0] ?>',
        
        // KPR Calculator state
        hargaRumah: <?= $harga ?>,
        dpPercent: 20,
        tenorYears: 15,
        sukuBunga: 6.5,
        
        get dpAmount() {
            return Math.round((this.hargaRumah * this.dpPercent) / 100);
        },
        get loanAmount() {
            return this.hargaRumah - this.dpAmount;
        },
        get monthlyInstallment() {
            const P = this.loanAmount;
            const annualRate = this.sukuBunga / 100;
            const monthlyRate = annualRate / 12;
            const totalMonths = this.tenorYears * 12;
            
            if (monthlyRate === 0) {
                return Math.round(P / totalMonths);
            }
            
            const installment = (P * monthlyRate * Math.pow(1 + monthlyRate, totalMonths)) / (Math.pow(1 + monthlyRate, totalMonths) - 1);
            return Math.round(installment);
        },
        formatRupiah(val) {
            return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(val);
        }
    }">

    <!-- Navbar -->
    <?= view('components/navbar') ?>

    <!-- ============ MAIN CONTENT ============ -->
    <main class="w-full flex flex-col relative overflow-hidden pb-24">
        <!-- Glow background blobs -->
        <div class="glow-blob w-[500px] h-[500px] top-12 left-[-150px] bg-amber-500/10 animate-float"></div>
        <div class="glow-blob w-[600px] h-[600px] bottom-10 right-[-150px] bg-blue-600/5"></div>

        <!-- Breadcrumbs & Header Section -->
        <section class="w-full pt-12 pb-6 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumbs -->
                <nav class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2 select-none">
                    <a href="<?= base_url('/') ?>" class="hover:text-amber-400 transition duration-200">Beranda</a>
                    <i class="fa-solid fa-chevron-right text-[8px] opacity-50"></i>
                    <a href="<?= base_url('properti/premium') ?>" class="hover:text-amber-400 transition duration-200">Katalog Premium</a>
                    <i class="fa-solid fa-chevron-right text-[8px] opacity-50"></i>
                    <span class="text-amber-400 truncate max-w-[200px] sm:max-w-xs"><?= esc($properti['judul']) ?></span>
                </nav>

                <!-- Page Header Info -->
                <div class="flex flex-col lg:flex-row lg:justify-between lg:items-end gap-6 border-b border-slate-800 pb-6">
                    <div class="space-y-3 max-w-4xl">
                        <!-- Badges -->
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3.5 py-1 text-slate-950 text-[10px] font-black uppercase tracking-widest rounded-full shadow-sm bg-gradient-to-r from-amber-400 to-amber-500 border border-amber-300/40">
                                💎 Properti Premium
                            </span>
                            <span class="px-3.5 py-1 bg-slate-800 text-amber-300 text-[10px] font-bold rounded-full shadow-sm border border-slate-700 uppercase">
                                <?= esc($properti['tipe'] ?? 'Dijual') ?>
                            </span>
                        </div>
                        <!-- Title & Location -->
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight leading-tight"><?= esc($properti['judul']) ?></h1>
                        <p class="text-sm font-semibold text-slate-400 flex items-center gap-2">
                            <i class="fa-solid fa-location-dot text-amber-400 text-base"></i>
                            <?= esc($properti['lokasi']) ?>
                        </p>
                    </div>

                    <!-- Price Block -->
                    <div class="flex flex-col lg:text-right shrink-0">
                        <span class="text-xs font-black text-slate-500 uppercase tracking-widest select-none">Harga Premium Eksklusif</span>
                        <span class="text-3xl sm:text-4xl font-black text-amber-400 tracking-tight mt-1"><?= $hargaFormatted ?></span>
                        <span class="text-xs font-bold text-slate-400 mt-1 select-none">Taksiran Cicilan <span class="text-amber-400 font-extrabold"><?= $cicilanEstimasi ?></span></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery & Core Info Layout -->
        <section class="w-full py-4 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Main Grid Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    
                    <!-- Left: Gallery & Specifications (Colspan 8) -->
                    <div class="lg:col-span-8 space-y-8">
                        
                        <!-- Interactive Gallery Card -->
                        <div class="glass-card-gold rounded-3xl overflow-hidden p-4 flex flex-col gap-4">
                            <!-- Main Large Photo View -->
                            <div class="relative aspect-[16/9] w-full rounded-2xl overflow-hidden bg-slate-950 border border-slate-800">
                                <img :src="activeImage" 
                                     alt="Property View Large"
                                     class="w-full h-full object-cover transition-all duration-700 select-none pointer-events-none">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/40 to-transparent pointer-events-none"></div>
                            </div>

                            <!-- Thumbnails Row -->
                            <div class="grid grid-cols-2 gap-3">
                                <?php foreach ($gallery as $img): ?>
                                <button @click="activeImage = '<?= $img ?>'"
                                        class="relative aspect-[4/3] rounded-xl overflow-hidden border-2 transition-all duration-300 active:scale-95 bg-slate-950"
                                        :class="activeImage === '<?= $img ?>' ? 'border-amber-400 scale-98 shadow-md' : 'border-transparent hover:opacity-80'">
                                    <img src="<?= $img ?>" class="w-full h-full object-cover select-none pointer-events-none" alt="Thumbnail">
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Specifications Grid (Luas Tanah, Luas Bangunan, Jenis Sertifikat, Kamar Tidur, Kamar Mandi) -->
                        <div class="glass-card-gold rounded-3xl p-8 space-y-6">
                            <h3 class="text-lg font-black text-white tracking-tight flex items-center gap-2">
                                <i class="fa-solid fa-list-check text-amber-400"></i> Spesifikasi Teknis Mendetail
                            </h3>
                            
                            <!-- Tech Specs Grid -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800/80 flex flex-col items-center text-center">
                                    <span class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center mb-2 shadow-sm">
                                        <i class="fa-solid fa-arrows-up-down-left-right text-sm"></i>
                                    </span>
                                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-wider">Luas Tanah</span>
                                    <span class="text-base font-extrabold text-white mt-1"><?= esc($properti['luas_tanah']) ?> m²</span>
                                </div>
                                <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800/80 flex flex-col items-center text-center">
                                    <span class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center mb-2 shadow-sm">
                                        <i class="fa-solid fa-maximize text-sm"></i>
                                    </span>
                                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-wider">Luas Bangunan</span>
                                    <span class="text-base font-extrabold text-white mt-1"><?= esc($properti['luas_bangunan']) ?> m²</span>
                                </div>
                                <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800/80 flex flex-col items-center text-center">
                                    <span class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center mb-2 shadow-sm">
                                        <i class="fa-solid fa-bed text-sm"></i>
                                    </span>
                                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-wider">Kamar Tidur</span>
                                    <span class="text-base font-extrabold text-white mt-1"><?= esc($properti['kamar_tidur'] ?: '-') ?> KT</span>
                                </div>
                                <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800/80 flex flex-col items-center text-center">
                                    <span class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center mb-2 shadow-sm">
                                        <i class="fa-solid fa-bath text-sm"></i>
                                    </span>
                                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-wider">Kamar Mandi</span>
                                    <span class="text-base font-extrabold text-white mt-1"><?= esc($properti['kamar_mandi'] ?: '-') ?> KM</span>
                                </div>
                            </div>

                            <!-- Additional Detail table list (especially Legalitas & Utility specs) -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-850 text-sm font-semibold text-slate-400">
                                <div class="flex justify-between items-center py-3.5 px-5 rounded-2xl bg-slate-900/40 border border-slate-800/50">
                                    <span class="flex items-center gap-2"><i class="fa-solid fa-file-signature text-amber-400 w-4"></i> Jenis Sertifikat</span>
                                    <span class="font-extrabold text-white"><?= esc($properti['sertifikat'] ?? 'SHM - Sertifikat Hak Milik') ?></span>
                                </div>
                                <div class="flex justify-between items-center py-3.5 px-5 rounded-2xl bg-slate-900/40 border border-slate-800/50">
                                    <span class="flex items-center gap-2"><i class="fa-solid fa-bolt text-amber-400 w-4"></i> Pasokan Listrik</span>
                                    <span class="font-extrabold text-white">2200 Watt</span>
                                </div>
                                <div class="flex justify-between items-center py-3.5 px-5 rounded-2xl bg-slate-900/40 border border-slate-800/50">
                                    <span class="flex items-center gap-2"><i class="fa-solid fa-faucet-drip text-amber-400 w-4"></i> Sumber Air</span>
                                    <span class="font-extrabold text-white">PDAM Surabaya</span>
                                </div>
                                <div class="flex justify-between items-center py-3.5 px-5 rounded-2xl bg-slate-900/40 border border-slate-800/50">
                                    <span class="flex items-center gap-2"><i class="fa-solid fa-key text-amber-400 w-4"></i> Kondisi Fisik</span>
                                    <span class="font-extrabold text-white">Baru &amp; Siap Huni</span>
                                </div>
                            </div>
                        </div>



                        <!-- Facility badges Grid -->
                        <div class="glass-card-gold rounded-3xl p-8 space-y-5">
                            <h3 class="text-lg font-black text-white tracking-tight flex items-center gap-2">
                                <i class="fa-solid fa-circle-check text-amber-400"></i> Fasilitas Unggulan Premium
                            </h3>
                            <div class="flex flex-wrap gap-3">
                                <?php 
                                $facilityIcons = [
                                    'Keamanan 24 Jam' => 'fa-shield-halved',
                                    'Dekat Galaxy Mall' => 'fa-bag-shopping',
                                    'Carport 2 Mobil' => 'fa-car',
                                    'Taman Depan' => 'fa-tree',
                                    'Akses MERR' => 'fa-road',
                                    'Smart Home System' => 'fa-robot',
                                    'Club House' => 'fa-building-columns',
                                    'Swimming Pool' => 'fa-person-swimming',
                                    'Security 24/7' => 'fa-shield-halved',
                                    'Green Area' => 'fa-seedling',
                                    'Akses Tol Dekat' => 'fa-road',
                                    'Bebas Banjir' => 'fa-water-ladder',
                                    'PDAM Lancar' => 'fa-faucet-drip',
                                    'Listrik 2200W' => 'fa-bolt',
                                    'SHM Ready' => 'fa-file-shield',
                                    'Private Lift' => 'fa-elevator',
                                    'Sky Lounge' => 'fa-cloud',
                                    'Infinite Pool' => 'fa-person-swimming',
                                    'Fitness Center' => 'fa-dumbbell',
                                    'Akses Plaza' => 'fa-hotel',
                                    'Dekat MERR' => 'fa-road',
                                    'Lantai Granit' => 'fa-border-all',
                                    'One Gate System' => 'fa-door-closed',
                                    'Taman Cantik' => 'fa-tree',
                                    'Siap Huni' => 'fa-key',
                                    'Garasi 2 Mobil' => 'fa-car-side',
                                    'Dapur Kering & Basah' => 'fa-kitchen-set',
                                    'Kawasan Elit' => 'fa-chess-king',
                                    'Akses Kolam' => 'fa-droplet',
                                    'Dekat Kampus UINSA' => 'fa-graduation-cap',
                                    'Cocok untuk Kos' => 'fa-people-roof',
                                    'Jalan Paving Lebar' => 'fa-road-barrier',
                                    'PDAM & Sumur' => 'fa-water',
                                    'Pinggir Jalan Raya' => 'fa-truck-fast',
                                    'Parkir Luas' => 'fa-square-parking',
                                    'Kawasan Komersial' => 'fa-store',
                                    'Listrik 4400W' => 'fa-bolt-lightning',
                                ];
                                foreach ($properti['fasilitas'] as $fac): 
                                    $icon = $facilityIcons[$fac] ?? 'fa-circle-check';
                                ?>
                                <span class="px-4 py-3 bg-slate-900/60 border border-slate-800 text-slate-300 font-extrabold text-xs rounded-2xl flex items-center gap-2 shadow-sm hover:border-amber-500/30 transition duration-300">
                                    <i class="fa-solid <?= $icon ?> text-amber-400 text-sm"></i> <?= esc($fac) ?>
                                </span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Maps Embed Card -->
                        <div class="glass-card-gold rounded-3xl p-8 space-y-4">
                            <div class="flex justify-between items-center flex-wrap gap-4">
                                <h3 class="text-lg font-black text-white tracking-tight flex items-center gap-2">
                                    <i class="fa-solid fa-map-location-dot text-amber-400"></i> Peta Lokasi Interaktif
                                </h3>
                                <span class="text-xs font-extrabold text-amber-400 bg-amber-500/10 border border-amber-500/20 px-3.5 py-1.5 rounded-xl flex items-center gap-1.5 select-none">
                                    <i class="fa-solid fa-location-dot text-amber-400"></i> Surabaya, Jawa Timur
                                </span>
                            </div>
                            <!-- glowing frame map -->
                            <div class="w-full aspect-[21/9] min-h-[280px] rounded-2xl overflow-hidden border border-slate-800 shadow-md">
                                <iframe src="<?= $properti['maps_embed'] ?>"
                                        class="w-full h-full border-none outline-none select-none"
                                        allowfullscreen=""
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column: CTA Hubungi Agen & KPR Simulator (Colspan 4) -->
                    <div class="lg:col-span-4 space-y-8">
                        
                        <!-- Premium Agent Details -->
                        <div class="glass-card-gold rounded-3xl p-6 space-y-6 sticky top-24">
                            <div>
                                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest select-none">Mitra Agen Pilihan VIP</span>
                                <div class="flex items-center gap-4 mt-3">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($properti['agen_nama']) ?>&background=D97706&color=000&bold=true"
                                         class="w-14 h-14 rounded-2xl object-cover shadow-md border-2 border-slate-800 select-none pointer-events-none">
                                    <div>
                                        <h4 class="text-base font-extrabold text-white"><?= esc($properti['agen_nama']) ?></h4>
                                        <p class="text-xs font-bold text-amber-400 flex items-center gap-1 mt-0.5 select-none">
                                            <i class="fa-solid fa-circle-check text-amber-400"></i> Agen Resmi GriyaGata
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-slate-850 pt-6 space-y-4">
                                <p class="text-xs font-semibold text-slate-400 leading-relaxed">
                                    Hubungi agen resmi kami untuk menjadwalkan survey eksklusif, proses negosiasi, atau konsultasi legalitas properti ini.
                                </p>

                                <!-- WhatsApp Button -->
                                <a href="<?= $linkWa ?>" 
                                   target="_blank" 
                                   class="w-full py-4 text-slate-950 font-black text-xs uppercase tracking-widest rounded-2xl flex items-center justify-center gap-2.5 transition-all duration-300 active:scale-95 shadow-xl"
                                   style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);"
                                   onmouseover="this.style.background='linear-gradient(135deg, #34D399 0%, #10B981 100%)'; this.style.boxShadow='0 8px 24px rgba(16, 185, 129, 0.5)';"
                                   onmouseout="this.style.background='linear-gradient(135deg, #10B981 0%, #059669 100%)'; this.style.boxShadow='0 4px 14px rgba(16, 185, 129, 0.3)';"
                                >
                                    <i class="fa-brands fa-whatsapp text-lg"></i> HUBUNGI VIA WHATSAPP
                                </a>
                            </div>
                        </div>

                        <!-- Real-time KPR Simulator -->
                        <div class="glass-card-gold rounded-3xl p-6 space-y-6">
                            <div>
                                <h3 class="text-base font-black text-white tracking-tight flex items-center gap-2 select-none">
                                    <i class="fa-solid fa-calculator text-amber-400"></i> Simulasi Angsuran KPR
                                </h3>
                                <p class="text-[11px] font-semibold text-slate-500 mt-1 select-none">Simulasikan angsuran bulanan secara langsung.</p>
                            </div>

                            <div class="space-y-4 border-t border-slate-850 pt-4">
                                <div class="flex justify-between items-center text-xs font-bold text-slate-400">
                                    <span>Harga Rumah</span>
                                    <span class="text-white font-extrabold" x-text="formatRupiah(hargaRumah)"></span>
                                </div>

                                <!-- DP slider -->
                                <div class="space-y-1.5">
                                    <div class="flex justify-between items-center text-xs font-bold">
                                        <span class="text-slate-400">Uang Muka (DP)</span>
                                        <span class="text-amber-400 font-black" x-text="dpPercent + '% (' + formatRupiah(dpAmount) + ')'"></span>
                                    </div>
                                    <input type="range" min="10" max="90" step="5" x-model="dpPercent"
                                           class="w-full h-1.5 bg-slate-800 rounded-lg appearance-none cursor-pointer accent-amber-400">
                                </div>

                                <div class="flex justify-between items-center py-2.5 px-3.5 bg-slate-900/60 border border-slate-800/80 rounded-xl text-xs font-bold">
                                    <span class="text-slate-400">Jumlah Pinjaman Pokok</span>
                                    <span class="text-white font-extrabold" x-text="formatRupiah(loanAmount)"></span>
                                </div>

                                <!-- Interest slider -->
                                <div class="space-y-1.5">
                                    <div class="flex justify-between items-center text-xs font-bold">
                                        <span class="text-slate-400">Suku Bunga / Tahun</span>
                                        <span class="text-amber-400 font-black" x-text="sukuBunga + '%'"></span>
                                    </div>
                                    <input type="range" min="1" max="15" step="0.1" x-model="sukuBunga"
                                           class="w-full h-1.5 bg-slate-800 rounded-lg appearance-none cursor-pointer accent-amber-400">
                                </div>

                                <!-- Tenor slider -->
                                <div class="space-y-1.5">
                                    <div class="flex justify-between items-center text-xs font-bold">
                                        <span class="text-slate-400">Masa Pinjaman (Tenor)</span>
                                        <span class="text-amber-400 font-black" x-text="tenorYears + ' Tahun'"></span>
                                    </div>
                                    <input type="range" min="5" max="30" step="1" x-model="tenorYears"
                                           class="w-full h-1.5 bg-slate-800 rounded-lg appearance-none cursor-pointer accent-amber-400">
                                </div>

                                <!-- Angsuran monthly display -->
                                <div class="p-4 rounded-2xl bg-gradient-to-br from-amber-500/10 to-amber-600/5 border border-amber-500/20 text-center space-y-1 select-none">
                                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Estimasi Angsuran / Bulan</span>
                                    <h4 class="text-2xl font-black text-amber-400 tracking-tight" x-text="formatRupiah(monthlyInstallment)"></h4>
                                    <span class="text-[9px] font-bold text-slate-500 block leading-tight">*Perhitungan estimasi anuitas. Hubungi bank terkait untuk rincian resmi.</span>
                                </div>
                                <a href="<?= base_url('kalkulator-kpr?harga=' . $harga . '&judul=' . urlencode($properti['judul'])) ?>"
                                   class="block w-full py-3 mt-3 text-center text-amber-400 border-2 border-amber-500 hover:bg-amber-500/10 text-xs font-bold uppercase tracking-wider rounded-xl transition duration-200">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Simulasi Lengkap
                                </a>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </section>
    </main>

    <!-- Footer -->
    <?= view('components/footer') ?>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 750, once: true, easing: 'ease-out-quart' });
    </script>
</body>
</html>
