<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Katalog Properti Premium 👑 | GriyaGata'; ?></title>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap');
        
        * { box-sizing: border-box; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #0B132B;
            color: #F8FAFC;
            scroll-behavior: smooth;
        }
        [x-cloak] { display: none !important; }

        /* Golden glow input on focus */
        .input-glow-gold:focus {
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.25), 0 4px 20px 0 rgba(245, 158, 11, 0.15);
            border-color: #F59E0B;
        }

        /* Glassmorphism Premium Gold Card */
        .glass-card-gold {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(245, 158, 11, 0.25);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease, border-color 0.4s ease;
        }
        .glass-card-gold:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(245, 158, 11, 0.15), 0 8px 16px rgba(0, 0, 0, 0.4);
            border-color: rgba(245, 158, 11, 0.6);
        }

        /* Gold Badge Gradient */
        .badge-gold {
            background: linear-gradient(135deg, #D97706 0%, #F59E0B 50%, #FBBF24 100%);
        }

        /* Royal Button Gradient */
        .btn-premium {
            background: linear-gradient(135deg, #1E3A8A 0%, #3B82F6 100%);
            box-shadow: 0 4px 18px rgba(59, 130, 246, 0.3);
        }
        .btn-premium:hover {
            background: linear-gradient(135deg, #3B82F6 0%, #60A5FA 100%);
            box-shadow: 0 8px 24px rgba(59, 130, 246, 0.5);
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
            50% { transform: translateY(-20px) scale(1.05); }
        }
        .animate-float {
            animation: float-slow 10s ease-in-out infinite;
        }
    </style>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('premiumCatalog', () => ({
                openLogin: false,
                mobileMenuOpen: false,
                
                // Search & Filter state
                searchQuery: '<?= esc($q ?? "") ?>',
                searchKecamatan: '<?= esc($lokasi ?? "") ?>',
                searchTypeProp: '<?= esc($tipe ?? "") ?>',
                searchHarga: '<?= esc($harga ?? "") ?>',
                
                // Master properti list from PHP
                propertiList: <?= json_encode($properti ?? []) ?> || [],
                
                // Pagination state
                currentPage: 1,
                itemsPerPage: 8,
                isLoading: false,
                
                init() {
                    this.$watch('searchQuery', () => this.currentPage = 1);
                    this.$watch('searchKecamatan', () => this.currentPage = 1);
                    this.$watch('searchTypeProp', () => this.currentPage = 1);
                    this.$watch('searchHarga', () => this.currentPage = 1);
                },
                
                get filteredProperties() {
                    return this.propertiList.filter(p => {
                        if (this.searchQuery) {
                            const q = this.searchQuery.toLowerCase();
                            if (!p.judul.toLowerCase().includes(q) && !p.lokasi.toLowerCase().includes(q)) return false;
                        }
                        if (this.searchKecamatan && !p.lokasi.toLowerCase().includes(this.searchKecamatan.toLowerCase())) return false;
                        if (this.searchTypeProp) {
                            const type = this.searchTypeProp;
                            if (type === 'apartemen' && !p.judul.toLowerCase().includes('apartemen')) return false;
                            if (type === 'rumah' && (p.judul.toLowerCase().includes('apartemen') || p.judul.toLowerCase().includes('ruko'))) return false;
                            if (type === 'ruko' && !p.judul.toLowerCase().includes('ruko')) return false;
                        }
                        if (this.searchHarga) {
                            const [min, max] = this.searchHarga.split('-').map(Number);
                            if (p.harga < min || p.harga > max) return false;
                        }
                        return true;
                    });
                },
                
                get totalPages() {
                    return Math.ceil(this.filteredProperties.length / this.itemsPerPage) || 1;
                },
                
                isPropertyVisible(id) {
                    if (this.isLoading) return false;
                    const filtered = this.filteredProperties;
                    const start = (this.currentPage - 1) * this.itemsPerPage;
                    const end = start + this.itemsPerPage;
                    
                    const idx = filtered.findIndex(p => Number(p.id) === Number(id));
                    if (idx === -1) return false;
                    
                    return idx >= start && idx < end;
                },
                
                changePage(page) {
                    if (page < 1 || page > this.totalPages) return;
                    this.isLoading = true;
                    
                    const gridEl = document.getElementById('grid-header');
                    if (gridEl) {
                        gridEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                    
                    setTimeout(() => {
                        this.currentPage = page;
                        this.isLoading = false;
                    }, 350);
                },
                
                formatRupiah(val) {
                    if (val >= 1000000000) {
                        return 'Rp ' + (val / 1000000000).toFixed(2).replace('.', ',') + ' M';
                    }
                    return 'Rp ' + (val / 1000000).toFixed(0) + ' Jt';
                }
            }));
        });
    </script>
</head>

<body x-data="premiumCatalog" class="min-h-screen relative overflow-x-hidden bg-[#0A0E1A]">

    <!-- Navbar -->
    <?= view('components/navbar') ?>

    <!-- ============ MAIN CONTENT ============ -->
    <main class="w-full flex flex-col relative pb-24">
        <!-- Gorgeous glowing ambient background blobs -->
        <div class="glow-blob w-[500px] h-[500px] top-24 left-[-200px] bg-amber-500/10 animate-float"></div>
        <div class="glow-blob w-[600px] h-[600px] bottom-24 right-[-200px] bg-blue-600/10"></div>
        <div class="glow-blob w-[400px] h-[400px] top-1/2 left-1/3 bg-indigo-500/5"></div>

        <!-- Header Section -->
        <section class="w-full pt-16 pb-8 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumbs -->
                <nav class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2 select-none">
                    <a href="<?= base_url('/') ?>" class="hover:text-amber-400 transition duration-200">Beranda</a>
                    <i class="fa-solid fa-chevron-right text-[8px] opacity-50"></i>
                    <span class="text-amber-400">Katalog Rumah Premium</span>
                </nav>

                <!-- Page Headline -->
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-slate-800 pb-8">
                    <div class="space-y-3">
                        <span class="px-3.5 py-1.5 bg-amber-500/20 text-amber-400 font-extrabold text-[10px] uppercase tracking-widest rounded-full border border-amber-500/30">
                            👑 Akses Premium Aktif
                        </span>
                        <h1 class="text-4xl sm:text-5xl font-black text-white tracking-tight leading-none mt-2">
                            Katalog Properti <span class="bg-gradient-to-r from-amber-400 via-yellow-300 to-amber-500 bg-clip-text text-transparent">Premium</span>
                        </h1>
                        <p class="text-sm font-semibold text-slate-400 max-w-2xl leading-relaxed">
                            Selamat datang di portal VIP GriyaGata. Anda telah membuka akses penuh untuk melihat detail mendalam, spesifikasi legalitas lengkap, dan berinteraksi langsung dengan agen properti terpilih.
                        </p>
                    </div>
                    <div class="shrink-0">
                        <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-slate-800 border border-slate-700 text-slate-300 hover:text-white hover:bg-slate-700 transition duration-300 text-xs font-bold uppercase tracking-wider shadow-sm">
                            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Search & Filter Card Section -->
        <section class="w-full py-4 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Golden Glassmorphism Filter Box -->
                <div class="p-6 rounded-3xl relative overflow-hidden shadow-2xl border border-amber-500/20"
                     style="background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
                    
                    <div class="absolute -right-20 -top-20 w-48 h-48 rounded-full bg-amber-500/5 blur-3xl pointer-events-none"></div>
                    <div class="absolute -left-20 -bottom-20 w-48 h-48 rounded-full bg-blue-500/5 blur-3xl pointer-events-none"></div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative z-10">
                        <!-- Search Input -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-amber-400 uppercase tracking-wider block ml-1 select-none">Cari Kata Kunci</label>
                            <div class="relative group">
                                <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-amber-400 transition duration-200"></i>
                                <input type="text"
                                       x-model="searchQuery"
                                       placeholder="Galaxy Mall, Citraland..."
                                       class="w-full pl-11 pr-4 py-3.5 bg-slate-900/90 text-white font-bold text-sm rounded-2xl border border-slate-800 outline-none transition-all duration-300 placeholder-slate-500 input-glow-gold">
                            </div>
                        </div>

                        <!-- Kecamatan Filter -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-amber-400 uppercase tracking-wider block ml-1 select-none">Kecamatan / Wilayah</label>
                            <div class="relative">
                                <i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
                                <select x-model="searchKecamatan"
                                        class="w-full pl-11 pr-10 py-3.5 bg-slate-900/90 text-slate-300 font-bold text-sm rounded-2xl border border-slate-800 outline-none transition-all duration-300 appearance-none input-glow-gold cursor-pointer">
                                    <option value="" class="bg-[#0A0E1A]">Semua Wilayah</option>
                                    <option value="Mulyorejo" class="bg-[#0A0E1A]">Mulyorejo (Surabaya Timur)</option>
                                    <option value="Sambikerep" class="bg-[#0A0E1A]">Sambikerep (Surabaya Barat)</option>
                                    <option value="Citraland" class="bg-[#0A0E1A]">Citraland (Surabaya Barat)</option>
                                    <option value="Jambangan" class="bg-[#0A0E1A]">Jambangan (Surabaya Selatan)</option>
                                    <option value="Tegalsari" class="bg-[#0A0E1A]">Tegalsari (Surabaya Pusat)</option>
                                    <option value="Rungkut" class="bg-[#0A0E1A]">Rungkut (Surabaya Timur)</option>
                                    <option value="Wonocolo" class="bg-[#0A0E1A]">Wonocolo (Surabaya Selatan)</option>
                                    <option value="Gubeng" class="bg-[#0A0E1A]">Gubeng (Surabaya Timur)</option>
                                    <option value="Wiyung" class="bg-[#0A0E1A]">Wiyung (Surabaya Barat)</option>
                                    <option value="Kenjeran" class="bg-[#0A0E1A]">Kenjeran (Surabaya Timur)</option>
                                    <option value="Sukomanunggal" class="bg-[#0A0E1A]">Sukomanunggal (Surabaya Barat)</option>
                                    <option value="Gayungan" class="bg-[#0A0E1A]">Gayungan (Surabaya Selatan)</option>
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>

                        <!-- Tipe Properti Filter -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-amber-400 uppercase tracking-wider block ml-1 select-none">Tipe Properti</label>
                            <div class="relative">
                                <i class="fa-solid fa-house-chimney absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
                                <select x-model="searchTypeProp"
                                        class="w-full pl-11 pr-10 py-3.5 bg-slate-900/90 text-slate-300 font-bold text-sm rounded-2xl border border-slate-800 outline-none transition-all duration-300 appearance-none input-glow-gold cursor-pointer">
                                    <option value="" class="bg-[#0A0E1A]">Semua Tipe</option>
                                    <option value="rumah" class="bg-[#0A0E1A]">Rumah Tinggal</option>
                                    <option value="apartemen" class="bg-[#0A0E1A]">Apartemen</option>
                                    <option value="ruko" class="bg-[#0A0E1A]">Rumah Toko (Ruko)</option>
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>

                        <!-- Rentang Harga Filter -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-amber-400 uppercase tracking-wider block ml-1 select-none">Rentang Harga</label>
                            <div class="relative">
                                <i class="fa-solid fa-tags absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
                                <select x-model="searchHarga"
                                        class="w-full pl-11 pr-10 py-3.5 bg-slate-900/90 text-slate-300 font-bold text-sm rounded-2xl border border-slate-800 outline-none transition-all duration-300 appearance-none input-glow-gold cursor-pointer">
                                    <option value="" class="bg-[#0A0E1A]">Semua Harga</option>
                                    <option value="0-1000000000" class="bg-[#0A0E1A]">&lt; Rp 1 Milyar</option>
                                    <option value="1000000000-2000000000" class="bg-[#0A0E1A]">Rp 1 M - Rp 2 M</option>
                                    <option value="2000000000-3500000000" class="bg-[#0A0E1A]">Rp 2 M - Rp 3.5 M</option>
                                    <option value="3500000000-10000000000" class="bg-[#0A0E1A]">&gt; Rp 3.5 Milyar</option>
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Properties Grid Section -->
        <section id="grid-header" class="w-full py-8 relative z-10 scroll-mt-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Main Premium Cards Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" x-show="!isLoading">
                    <?php foreach ($properti as $index => $p) : ?>
                        <!-- Customized Premium Card Inline to perfectly control layouts and BACA SELENGKAPNYA CTA -->
                        <div class="property-card-wrapper h-full"
                             x-show="isPropertyVisible(<?= $p['id'] ?>)"
                             x-transition:enter="transition ease-out duration-400"
                             x-transition:enter-start="opacity-0 translate-y-4"
                             x-transition:enter-end="opacity-100 translate-y-0">
                            
                            <article class="property-card group flex flex-col h-full rounded-3xl overflow-hidden glass-card-gold border border-amber-500/20"
                                     data-aos="fade-up" data-aos-delay="<?= $index * 60 ?>">

                                <!-- Image Wrapper -->
                                <div class="relative overflow-hidden aspect-[4/3] bg-slate-950 shrink-0">
                                    <!-- Premium Floating Badge -->
                                    <div class="absolute top-4 left-4 z-10 flex gap-2 flex-wrap">
                                        <span class="px-3.5 py-1 text-white text-[9px] font-black uppercase tracking-widest rounded-full shadow-md bg-gradient-to-r from-amber-600 to-amber-400 border border-amber-400/35 flex items-center gap-1">
                                            <i class="fa-solid fa-crown text-[8px]"></i> Premium
                                        </span>
                                        <span class="px-3.5 py-1 bg-slate-900/80 text-amber-300 text-[9px] font-bold tracking-wider rounded-full border border-slate-700 uppercase">
                                            <?= esc($p['tipe'] ?? 'Dijual') ?>
                                        </span>
                                    </div>

                                    <?php
                                    $gambar = $p['gambar'] ?? '';
                                    $gambarSrc = '';
                                    $arrayGambar = [
                                        'https://images.unsplash.com/photo-1600585154340-be6199f7d009?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1600607687940-4e2a09615d2f?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1600566753190-17f0bb2a6c3e?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1512915922686-57c11dde9b6b?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1602941525421-8f8b81d3edbb?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1502672023488-70e25813eb80?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1502005229762-fc1b2381f083?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1507089947368-19c1da9775ae?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1448630360428-654a95b93fc1?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1513584684374-8bab748fbf90?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1516455590571-18256e5bb9ff?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1469022563428-aa04fef9f5a2?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1515263487990-61b07816b324?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1537726253471-2b36f52e8d98?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1501183007986-d0d080b147f9?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1558036117-15d82a90b9b1?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1600210491892-03d54c0aaf87?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1523217582562-09d0def993a6?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1583608205776-bfd35f0d9f83?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1592595896551-12b371d546d5?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1560185007-cde436f6a4d0?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1560184897-ae75f418493e?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1600573472591-ee6b68d14c68?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1549517045-bc93de075e53?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1554995207-11ee2126b743?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1600607687644-c7171b42498f?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1600566752355-35792bedcfea?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1618219908412-a29a1bb7b86e?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1588880331179-bc9b93a8b5d8?auto=format&fit=crop&w=600&q=80',
                                        'https://images.unsplash.com/photo-1527030280862-64139fbe04ca?auto=format&fit=crop&w=600&q=80'
                                    ];
                                    $indexGambar = (($p['id'] ?? 1) * 7 + (int)substr((string)($p['harga'] ?? 0), 0, 2)) % count($arrayGambar);
                                    $fallbackSrc = $arrayGambar[$indexGambar];

                                    if (!empty($gambar) && $gambar !== 'default.jpg') {
                                        if (filter_var($gambar, FILTER_VALIDATE_URL)) {
                                            $gambarSrc = $gambar;
                                        } else {
                                            if (file_exists(FCPATH . 'uploads/properti/' . $gambar)) {
                                                $gambarSrc = base_url('uploads/properti/' . $gambar);
                                            } elseif (file_exists(FCPATH . 'uploads/property_photos/' . $gambar)) {
                                                $gambarSrc = base_url('uploads/property_photos/' . $gambar);
                                            } elseif (file_exists(FCPATH . 'uploads/' . $gambar)) {
                                                $gambarSrc = base_url('uploads/' . $gambar);
                                            } else {
                                                $gambarSrc = $fallbackSrc;
                                            }
                                        }
                                    } else {
                                        $gambarSrc = $fallbackSrc;
                                    }
                                    ?>
                                    <img src="<?= $gambarSrc ?>"
                                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=800&q=80';"
                                         alt="<?= esc($p['judul']) ?>"
                                         class="w-full h-full object-cover group-hover:scale-106 transition-transform duration-700 select-none pointer-events-none" />

                                    <!-- Ambient Dark Gradient Shadow -->
                                    <div class="absolute inset-x-0 bottom-0 h-20 pointer-events-none"
                                         style="background: linear-gradient(to top, rgba(10,14,26,0.6), transparent);"></div>
                                </div>

                                <!-- Card Details Info -->
                                <div class="flex flex-col flex-1 p-6 gap-4">
                                    <!-- Price and Installment -->
                                    <div class="flex items-baseline justify-between gap-2 flex-wrap">
                                        <span class="text-2xl font-black text-amber-400 tracking-tight">
                                            <?= 'Rp ' . ($p['harga'] >= 1000000000 ? number_format($p['harga'] / 1000000000, 2, ',', '.') . ' M' : number_format($p['harga'] / 1000000, 0, ',', '.') . ' Jt') ?>
                                        </span>
                                        <span class="text-[10px] font-black text-slate-400 tracking-wider">
                                            <?= $p['harga'] >= 1000000000 ? '~12 Jt/bln' : '~5 Jt/bln' ?>
                                        </span>
                                    </div>

                                    <!-- Title & Location -->
                                    <div class="space-y-1.5 flex-1">
                                        <h4 class="text-sm font-extrabold text-white line-clamp-2 leading-snug group-hover:text-amber-400 transition-colors duration-200">
                                            <?= esc($p['judul']) ?>
                                        </h4>
                                        <p class="text-[11px] font-bold text-slate-400 flex items-center gap-1.5">
                                            <i class="fa-solid fa-location-dot text-amber-400 text-[10px]"></i>
                                            <?= esc($p['lokasi']) ?>
                                        </p>
                                    </div>

                                    <!-- Specs technical details row -->
                                    <div class="flex items-center gap-4 py-3 border-y border-slate-800 text-[11px] font-bold text-slate-400">
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-solid fa-bed text-amber-500 text-xs"></i>
                                            <?= esc($p['kamar_tidur']) ?>
                                        </span>
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-solid fa-bath text-amber-500 text-xs"></i>
                                            <?= esc($p['kamar_mandi']) ?>
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <span class="text-amber-500 font-extrabold text-[10px]">LT</span> <?= esc($p['luas_tanah']) ?> m²
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <span class="text-amber-500 font-extrabold text-[10px]">LB</span> <?= esc($p['luas_bangunan']) ?> m²
                                        </span>
                                    </div>

                                    <!-- CRITICAL CTA: BACA SELENGKAPNYA -->
                                    <a href="<?= base_url('properti/premium/detail/' . $p['id']) ?>"
                                       class="w-full py-3.5 rounded-2xl text-xs font-black uppercase tracking-widest text-slate-900 btn-premium text-center flex items-center justify-center gap-2 transition-all duration-300 active:scale-95 shadow-md"
                                       style="background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 50%, #D97706 100%); box-shadow: 0 4px 18px rgba(245, 158, 11, 0.25);"
                                       onmouseover="this.style.background='linear-gradient(135deg, #FDE047 0%, #FBBF24 50%, #F59E0B 100%)'; this.style.boxShadow='0 8px 24px rgba(245, 158, 11, 0.45)';"
                                       onmouseout="this.style.background='linear-gradient(135deg, #FBBF24 0%, #F59E0B 50%, #D97706 100%)'; this.style.boxShadow='0 4px 18px rgba(245, 158, 11, 0.25)';"
                                    >BACA SELENGKAPNYA <i class="fa-solid fa-arrow-right text-[9px]"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>

                    <!-- Dynamic Empty State -->
                    <div class="col-span-full" 
                         x-cloak
                         x-show="filteredProperties.length === 0">
                         <div class="py-20 text-center glass-card-gold rounded-3xl max-w-2xl mx-auto border border-amber-500/10">
                            <div class="w-16 h-16 bg-amber-500/10 rounded-full flex items-center justify-center mx-auto mb-4 border border-amber-500/20">
                                <i class="fa-solid fa-house-circle-xmark text-3xl text-amber-400 animate-pulse"></i>
                            </div>
                            <h3 class="text-xl font-black text-white tracking-tight">Properti Premium Tidak Ditemukan</h3>
                            <p class="text-slate-400 text-xs font-semibold mt-2 max-w-sm mx-auto leading-relaxed">
                                Tidak ada properti premium yang cocok dengan kriteria filter Anda. Coba reset pencarian di bawah.
                            </p>
                            <button @click="searchQuery = ''; searchKecamatan = ''; searchTypeProp = ''; searchHarga = ''"
                                    class="mt-6 px-6 py-3 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-900 font-extrabold text-xs uppercase tracking-widest rounded-xl transition duration-300 shadow-md">
                                Reset Semua Filter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Skeleton Pulse Loader during transition changes -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" x-show="isLoading" x-cloak>
                    <?php for ($i = 0; $i < 4; $i++): ?>
                    <div class="rounded-3xl overflow-hidden glass-card-gold p-6 space-y-5 animate-pulse border border-slate-800">
                        <div class="w-full aspect-[4/3] bg-slate-800 border border-slate-700 rounded-2xl"></div>
                        <div class="space-y-2">
                            <div class="h-5 bg-slate-800 rounded-xl w-2/3"></div>
                            <div class="h-3 bg-slate-800 rounded-lg w-1/3"></div>
                        </div>
                        <div class="space-y-2 border-y border-slate-800 py-4">
                            <div class="h-4 bg-slate-800 rounded-lg w-full"></div>
                        </div>
                        <div class="h-12 bg-slate-800 rounded-2xl w-full"></div>
                    </div>
                    <?php endfor; ?>
                </div>

                <!-- Premium Golden Pagination Bar -->
                <div class="flex justify-center items-center gap-2.5 mt-16 select-none relative z-10"
                     x-show="totalPages > 1"
                     x-cloak>
                    
                    <!-- Back Prev Button -->
                    <button @click="changePage(currentPage - 1)"
                            :disabled="currentPage === 1"
                            class="w-11 h-11 rounded-xl flex items-center justify-center border border-slate-800 transition-all duration-300 active:scale-90 font-bold"
                            :class="currentPage === 1 ? 'opacity-30 cursor-not-allowed bg-slate-900 text-slate-600' : 'bg-slate-900 hover:bg-slate-800 text-amber-400 hover:border-amber-500 hover:shadow-lg'">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    
                    <!-- Numerical page buttons dynamically mapped -->
                    <template x-for="page in totalPages" :key="page">
                        <button @click="changePage(page)"
                                class="w-11 h-11 rounded-xl flex items-center justify-center font-extrabold text-sm border transition-all duration-300 active:scale-90"
                                :class="currentPage === page ? 'text-slate-950 border-transparent shadow-lg' : 'bg-slate-900 border-slate-800 text-slate-400 hover:bg-slate-800 hover:text-amber-400 hover:border-amber-500'"
                                :style="currentPage === page ? 'background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%); border: none; box-shadow: 0 4px 14px rgba(245,158,11,0.3);' : ''"
                                x-text="page">
                        </button>
                    </template>
                    
                    <!-- Next Button -->
                    <button @click="changePage(currentPage + 1)"
                            :disabled="currentPage === totalPages"
                            class="w-11 h-11 rounded-xl flex items-center justify-center border border-slate-800 transition-all duration-300 active:scale-90 font-bold"
                            :class="currentPage === totalPages ? 'opacity-30 cursor-not-allowed bg-slate-900 text-slate-600' : 'bg-slate-900 hover:bg-slate-800 text-amber-400 hover:border-amber-500 hover:shadow-lg'">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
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
