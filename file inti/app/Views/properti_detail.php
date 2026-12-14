<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Detail Properti | GriyaGata'; ?></title>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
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

        /* Soft blue glow on focus inputs */
        .input-glow:focus {
            box-shadow: 0 0 0 4px rgba(120, 160, 255, 0.24), 0 2px 16px 0 rgba(18, 61, 255, 0.12);
            border-color: #4F7DFF;
        }

        /* Glassmorphism Premium Card */
        .glass-card-premium {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(120, 160, 255, 0.20);
            box-shadow: 0 10px 30px rgba(120, 160, 255, 0.12);
            transition: transform 0.35s cubic-bezier(0.22, 0.68, 0, 1.2), box-shadow 0.35s ease, border-color 0.35s ease;
        }
        .glass-card-premium:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px -6px rgba(120, 160, 255, 0.22), 0 4px 12px -4px rgba(120, 160, 255, 0.12);
            border-color: rgba(79, 125, 255, 0.35);
        }

        /* Decorative Blur Glow Blobs */
        .glow-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            pointer-events: none;
            z-index: 1;
            opacity: 0.40;
        }

        /* Custom glow animations */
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
// Formatting prices beautifully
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
        openLogin: <?= (isset($_GET['login']) || session()->getFlashdata('error')) ? 'true' : 'false' ?>,
        mobileMenuOpen: false,
        activeImage: '<?= $gallery[0] ?>',
        isPremium: <?= session()->get('is_premium') ? 'true' : 'false' ?>,
        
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
    <main class="w-full flex flex-col relative overflow-hidden bg-[#EEF4FF] pb-24">
        <!-- Glow background blobs -->
        <div class="glow-blob w-[500px] h-[500px] top-12 left-[-150px] bg-[#7EA6FF] opacity-30 animate-float"></div>
        <div class="glow-blob w-[600px] h-[600px] bottom-10 right-[-150px] bg-[#4F7DFF] opacity-20"></div>

        <!-- Breadcrumbs & Header Section -->
        <section class="w-full pt-10 pb-6 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumbs -->
                <nav class="text-xs font-bold text-[#475569]/70 uppercase tracking-widest mb-4 flex items-center gap-2 select-none">
                    <a href="<?= base_url('/') ?>" class="hover:text-[#123DFF] transition duration-200">Beranda</a>
                    <i class="fa-solid fa-chevron-right text-[8px] opacity-55"></i>
                    <a href="<?= base_url('properti') ?>" class="hover:text-[#123DFF] transition duration-200">Katalog Properti</a>
                    <i class="fa-solid fa-chevron-right text-[8px] opacity-55"></i>
                    <span class="text-[#123DFF] truncate max-w-[200px] sm:max-w-xs"><?= esc($properti['judul']) ?></span>
                </nav>

                <!-- Page Header with Title, Badges, and Price -->
                <div class="flex flex-col lg:flex-row lg:justify-between lg:items-end gap-6 border-b border-slate-200/80 pb-6">
                    <div class="space-y-3 max-w-4xl">
                        <!-- Badges -->
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3.5 py-1 text-white text-[10px] font-extrabold uppercase tracking-widest rounded-full shadow-sm" style="background: linear-gradient(90deg, #123DFF, #4F7DFF);">
                                Dijual
                            </span>
                            <?php if ($properti['id'] % 2 === 0): ?>
                            <span class="px-3.5 py-1 bg-amber-400 text-white text-[10px] font-extrabold rounded-full shadow-sm flex items-center gap-1 border border-amber-200/50">
                                💎 Premium Properti
                            </span>
                            <?php endif; ?>
                        </div>
                        <!-- Title & Location -->
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#0F172A] tracking-tight leading-tight"><?= esc($properti['judul']) ?></h1>
                        <p class="text-sm font-semibold text-[#475569] flex items-center gap-2">
                            <i class="fa-solid fa-location-dot text-[#123DFF] text-base"></i>
                            <?= esc($properti['lokasi']) ?>
                        </p>
                    </div>

                    <!-- Price Block -->
                    <div class="flex flex-col lg:text-right shrink-0">
                        <span class="text-xs font-black text-[#475569] uppercase tracking-widest select-none">Harga Penawaran</span>
                        <span class="text-3xl sm:text-4xl font-black text-[#123DFF] tracking-tight mt-1"><?= $hargaFormatted ?></span>
                        <span class="text-xs font-bold text-[#475569] mt-1 select-none">Cicilan Mulai <span class="text-[#123DFF] font-extrabold"><?= $cicilanEstimasi ?></span></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery & Core Info Layout -->
        <section class="w-full py-4 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Main Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    
                    <!-- Left: Gallery & Details (Colspan 8) -->
                    <div class="lg:col-span-8 space-y-8">
                        
                        <!-- Premium Interactive Gallery Card -->
                        <div class="glass-card-premium rounded-3xl overflow-hidden p-4 flex flex-col gap-4">
                            <!-- Main Large Photo View -->
                            <div class="relative aspect-[16/9] w-full rounded-2xl overflow-hidden bg-[#EEF4FF]">
                                <img :src="activeImage" 
                                     alt="Property View Large"
                                     class="w-full h-full object-cover transition-all duration-700 select-none pointer-events-none">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/20 to-transparent pointer-events-none"></div>
                            </div>

                            <!-- Thumbnails Selection Row -->
                            <div class="grid grid-cols-2 gap-3">
                                <?php foreach ($gallery as $img): ?>
                                <button @click="activeImage = '<?= $img ?>'"
                                        class="relative aspect-[4/3] rounded-xl overflow-hidden border-2 transition-all duration-300 active:scale-95 bg-[#EEF4FF]"
                                        :class="activeImage === '<?= $img ?>' ? 'border-[#123DFF] scale-98 shadow-md' : 'border-transparent hover:opacity-85'">
                                    <img src="<?= $img ?>" class="w-full h-full object-cover select-none pointer-events-none" alt="Thumbnail">
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Specifications Premium Grid -->
                        <div class="glass-card-premium rounded-3xl p-8 space-y-6">
                            <h3 class="text-lg font-black text-[#0F172A] tracking-tight flex items-center gap-2">
                                <i class="fa-solid fa-list-check text-[#123DFF]"></i> Spesifikasi Hunian
                            </h3>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                <div class="p-4 rounded-2xl bg-white/60 border border-slate-100 flex flex-col items-center text-center">
                                    <span class="w-9 h-9 rounded-xl bg-blue-50 text-[#123DFF] flex items-center justify-center mb-2 shadow-sm"><i class="fa-solid fa-arrows-left-right-to-line text-sm"></i></span>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Luas Tanah</span>
                                    <span class="text-base font-extrabold text-slate-800 mt-1"><?= esc($properti['luas_tanah']) ?> m²</span>
                                </div>
                                <div class="p-4 rounded-2xl bg-white/60 border border-slate-100 flex flex-col items-center text-center">
                                    <span class="w-9 h-9 rounded-xl bg-blue-50 text-[#123DFF] flex items-center justify-center mb-2 shadow-sm"><i class="fa-solid fa-expand text-sm"></i></span>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Luas Bangunan</span>
                                    <span class="text-base font-extrabold text-slate-800 mt-1"><?= esc($properti['luas_bangunan']) ?> m²</span>
                                </div>
                                <div class="p-4 rounded-2xl bg-white/60 border border-slate-100 flex flex-col items-center text-center">
                                    <span class="w-9 h-9 rounded-xl bg-blue-50 text-[#123DFF] flex items-center justify-center mb-2 shadow-sm"><i class="fa-solid fa-bed text-sm"></i></span>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Kamar Tidur</span>
                                    <span class="text-base font-extrabold text-slate-800 mt-1"><?= esc($properti['kamar_tidur'] ?: '-') ?> KT</span>
                                </div>
                                <div class="p-4 rounded-2xl bg-white/60 border border-slate-100 flex flex-col items-center text-center">
                                    <span class="w-9 h-9 rounded-xl bg-blue-50 text-[#123DFF] flex items-center justify-center mb-2 shadow-sm"><i class="fa-solid fa-bath text-sm"></i></span>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Kamar Mandi</span>
                                    <span class="text-base font-extrabold text-slate-800 mt-1"><?= esc($properti['kamar_mandi'] ?: '-') ?> KM</span>
                                </div>
                            </div>

                            <!-- Additional Detail list -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-200/60 text-sm font-semibold text-slate-600">
                                <div class="flex justify-between items-center py-2 px-4 rounded-xl bg-white/30 border border-slate-100/50">
                                    <span>Sertifikat Legalitas</span>
                                    <span class="font-extrabold text-slate-800">SHM (Sertifikat Hak Milik)</span>
                                </div>
                                <div class="flex justify-between items-center py-2 px-4 rounded-xl bg-white/30 border border-slate-100/50">
                                    <span>Listrik Rumah</span>
                                    <span class="font-extrabold text-slate-800">2200 Watt</span>
                                </div>
                                <div class="flex justify-between items-center py-2 px-4 rounded-xl bg-white/30 border border-slate-100/50">
                                    <span>Sumber Air</span>
                                    <span class="font-extrabold text-slate-800">PDAM Surabaya</span>
                                </div>
                                <div class="flex justify-between items-center py-2 px-4 rounded-xl bg-white/30 border border-slate-100/50">
                                    <span>Kondisi Bangunan</span>
                                    <span class="font-extrabold text-slate-800">Baru &amp; Siap Huni</span>
                                </div>
                            </div>
                        </div>



                        <!-- Facility badges Grid -->
                        <div class="glass-card-premium rounded-3xl p-8 space-y-5">
                            <h3 class="text-lg font-black text-[#0F172A] tracking-tight flex items-center gap-2">
                                <i class="fa-solid fa-circle-check text-[#123DFF]"></i> Fasilitas Unggulan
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
                                <span class="px-4 py-2.5 bg-white/60 border border-slate-100 text-slate-700 font-extrabold text-xs rounded-2xl flex items-center gap-2 shadow-sm">
                                    <i class="fa-solid <?= $icon ?> text-[#123DFF] text-sm"></i> <?= esc($fac) ?>
                                </span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Maps Embed Card -->
                        <div class="glass-card-premium rounded-3xl p-8 space-y-4">
                            <div class="flex justify-between items-center flex-wrap gap-4">
                                <h3 class="text-lg font-black text-[#0F172A] tracking-tight flex items-center gap-2">
                                    <i class="fa-solid fa-map-location-dot text-[#123DFF]"></i> Peta Lokasi Interaktif
                                </h3>
                                <span class="text-xs font-extrabold text-[#475569] bg-blue-50 border border-blue-100 px-3.5 py-1.5 rounded-xl flex items-center gap-1.5">
                                    <i class="fa-solid fa-location-dot text-[#123DFF]"></i> Surabaya, Jawa Timur
                                </span>
                            </div>
                            <!-- Glowing Map Frame -->
                            <div class="w-full aspect-[21/9] min-h-[280px] rounded-2xl overflow-hidden border border-slate-200 shadow-md">
                                <iframe src="<?= $properti['maps_embed'] ?>"
                                        class="w-full h-full border-none outline-none select-none"
                                        allowfullscreen=""
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>

                    </div>

                    <!-- Right: Call to Actions & KPR Simulator (Colspan 4) -->
                    <div class="lg:col-span-4 space-y-8">
                        
                        <!-- Floating Agent Card -->
                        <div class="glass-card-premium rounded-3xl p-6 space-y-6 sticky top-24">
                            
                            <!-- Header Info -->
                            <div>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest select-none">Agen Properti Terpercaya</span>
                                <div class="flex items-center gap-4 mt-3">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($properti['agen_nama']) ?>&background=123DFF&color=fff&bold=true"
                                         class="w-14 h-14 rounded-2xl object-cover shadow-md border-2 border-white select-none pointer-events-none">
                                    <div>
                                        <h4 class="text-base font-extrabold text-[#0F172A]"><?= esc($properti['agen_nama']) ?></h4>
                                        <p class="text-xs font-bold text-slate-400 flex items-center gap-1 mt-0.5">
                                            <i class="fa-solid fa-circle-check text-blue-500"></i> Agen Resmi GriyaGata
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-slate-200/60 pt-6 space-y-4">
                                <p class="text-xs font-semibold text-slate-600 leading-relaxed">
                                    Tertarik untuk survey lokasi, bertanya spesifikasi lebih rinci, atau melakukan penawaran? Segera hubungi agen kami.
                                </p>

                                <!-- WhatsApp CTA Button -->
                                <a href="<?= $linkWa ?>" 
                                   target="_blank" 
                                   class="w-full py-4 text-white font-extrabold text-xs uppercase tracking-widest rounded-2xl flex items-center justify-center gap-2.5 transition-all duration-300 active:scale-95 shadow-xl shadow-emerald-200"
                                   style="background: linear-gradient(135deg, #059669 0%, #10B981 50%, #34D399 100%);"
                                   onmouseover="this.style.background='linear-gradient(135deg, #10B981 0%, #34D399 60%, #A7F3D0 100%)'; this.style.boxShadow='0 10px 24px rgba(16,185,129,0.38)';"
                                   onmouseout="this.style.background='linear-gradient(135deg, #059669 0%, #10B981 50%, #34D399 100%)'; this.style.boxShadow='0 4px 14px rgba(16,185,129,0.25)';"
                                >
                                    <i class="fa-brands fa-whatsapp text-lg"></i> Hubungi via WhatsApp
                                </a>
                            </div>

                        </div>

                        <!-- Interactive KPR Simulation Card -->
                        <div class="glass-card-premium rounded-3xl p-6 space-y-6">
                            <div>
                                <h3 class="text-base font-black text-[#0F172A] tracking-tight flex items-center gap-2">
                                    <i class="fa-solid fa-calculator text-[#123DFF]"></i> Simulasi KPR Mandiri
                                </h3>
                                <p class="text-[11px] font-semibold text-slate-400 mt-1 select-none">Hitung taksiran cicilan bulanan secara real-time.</p>
                            </div>

                            <div class="space-y-4 border-t border-slate-200/60 pt-4">
                                <!-- Price display -->
                                <div class="flex justify-between items-center text-xs font-bold text-slate-500">
                                    <span>Harga Rumah</span>
                                    <span class="text-slate-800 font-extrabold" x-text="formatRupiah(hargaRumah)"></span>
                                </div>

                                <!-- Down Payment (DP) Percent Slider -->
                                <div class="space-y-1.5">
                                    <div class="flex justify-between items-center text-xs font-bold">
                                        <span class="text-slate-500">Uang Muka (DP)</span>
                                        <span class="text-[#123DFF] font-black" x-text="dpPercent + '% (' + formatRupiah(dpAmount) + ')'"></span>
                                    </div>
                                    <input type="range" min="10" max="90" step="5" x-model="dpPercent"
                                           class="w-full h-1.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#123DFF]">
                                </div>

                                <!-- Loan Amount display -->
                                <div class="flex justify-between items-center py-2 px-3.5 bg-white/60 border border-slate-100 rounded-xl text-xs font-bold">
                                    <span class="text-slate-500">Jumlah Pinjaman Pokok</span>
                                    <span class="text-slate-800 font-extrabold" x-text="formatRupiah(loanAmount)"></span>
                                </div>

                                <!-- Interest Rate Slider -->
                                <div class="space-y-1.5">
                                    <div class="flex justify-between items-center text-xs font-bold">
                                        <span class="text-slate-500">Suku Bunga per Tahun</span>
                                        <span class="text-[#123DFF] font-black" x-text="sukuBunga + '%'"></span>
                                    </div>
                                    <input type="range" min="1" max="15" step="0.1" x-model="sukuBunga"
                                           class="w-full h-1.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#123DFF]">
                                </div>

                                <!-- Tenor Years Slider -->
                                <div class="space-y-1.5">
                                    <div class="flex justify-between items-center text-xs font-bold">
                                        <span class="text-slate-500">Jangka Waktu (Tenor)</span>
                                        <span class="text-[#123DFF] font-black" x-text="tenorYears + ' Tahun'"></span>
                                    </div>
                                    <input type="range" min="5" max="30" step="1" x-model="tenorYears"
                                           class="w-full h-1.5 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#123DFF]">
                                </div>

                                <!-- Result Block -->
                                <div class="p-4 rounded-2xl bg-gradient-to-br from-blue-50 to-blue-100/50 border border-blue-200/50 text-center space-y-1">
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest select-none">Angsuran Bulanan Estimasi</span>
                                    <h4 class="text-xl sm:text-2xl font-black text-[#123DFF] tracking-tight" x-text="formatRupiah(monthlyInstallment)"></h4>
                                    <span class="text-[9px] font-semibold text-slate-400 block select-none">*Taksiran anuitas efektif. Belum termasuk biaya administrasi &amp; asuransi bank.</span>
                                </div>
                                <a href="<?= base_url('kalkulator-kpr?harga=' . $harga . '&judul=' . urlencode($properti['judul'])) ?>"
                                   class="block w-full py-3 mt-3 text-center text-[#123DFF] border-2 border-[#123DFF] hover:bg-blue-50 text-xs font-bold uppercase tracking-wider rounded-xl transition duration-200">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Simulasi Lengkap
                                </a>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </section>
    </main>

    <!-- Modals (Gating Modals for consistency) -->
    <?= view('login_modal') ?>

    <!-- Footer -->
    <?= view('components/footer') ?>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 750, once: true, easing: 'ease-out-quart' });
    </script>
</body>
</html>
