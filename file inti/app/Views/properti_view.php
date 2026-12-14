<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Katalog Properti | GriyaGata'; ?></title>
    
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
            transform: translateY(-6px);
            box-shadow: 0 20px 48px -8px rgba(120, 160, 255, 0.28), 0 4px 16px -4px rgba(120, 160, 255, 0.16);
            border-color: rgba(79, 125, 255, 0.40);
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

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('propertiCatalog', () => ({
                openLogin: <?= (isset($_GET['login']) || session()->getFlashdata('error')) ? 'true' : 'false' ?>,
                mobileMenuOpen: false,
                showPremiumModal: false,
                selectedPropertyUrl: '',
                isPremium: <?= session()->get('is_premium') ? 'true' : 'false' ?>,
                
                // Search & Filter state
                searchQuery: '<?= esc($q ?? "") ?>',
                searchKecamatan: '<?= esc($lokasi ?? "") ?>',
                searchTypeProp: '<?= esc($tipe ?? "") ?>',
                searchHarga: '<?= esc($harga ?? "") ?>',
                
                // Master properti list from PHP
                propertiList: <?= json_encode($properti ?? []) ?> || [],
                
                // Pagination state
                currentPage: 1,
                itemsPerPage: 12,
                isLoading: false,
                
                init() {
                    // Reset to page 1 whenever any search filter changes
                    this.$watch('searchQuery', () => this.currentPage = 1);
                    this.$watch('searchKecamatan', () => this.currentPage = 1);
                    this.$watch('searchTypeProp', () => this.currentPage = 1);
                    this.$watch('searchHarga', () => this.currentPage = 1);
                },
                
                openPropertyDetail(url) {
                    if (this.isPremium) {
                        window.location.href = url;
                    } else {
                        this.selectedPropertyUrl = url;
                        this.showPremiumModal = true;
                    }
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
                    
                    // Smoothly scroll back to the grid header
                    const gridEl = document.getElementById('grid-header');
                    if (gridEl) {
                        gridEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                    
                    setTimeout(() => {
                        this.currentPage = page;
                        this.isLoading = false;
                    }, 350);
                }
            }));
        });
    </script>
</head>

<body x-data="propertiCatalog">

    <!-- Flash Messages (For consistency with homepage) -->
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

    <!-- Navbar -->
    <?= view('components/navbar') ?>

    <!-- ============ MAIN CONTENT ============ -->
    <main class="w-full flex flex-col relative overflow-hidden bg-[#EEF4FF] pb-24">
        <!-- Glow Blobs for Immersive Background -->
        <div class="glow-blob w-[500px] h-[500px] top-12 left-[-150px] bg-[#7EA6FF] opacity-35 animate-float"></div>
        <div class="glow-blob w-[600px] h-[600px] bottom-10 right-[-150px] bg-[#4F7DFF] opacity-25"></div>

        <!-- Breadcrumbs & Header Section -->
        <section class="w-full pt-12 pb-6 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumbs -->
                <nav class="text-xs font-bold text-[#475569]/70 uppercase tracking-widest mb-3 flex items-center gap-2 select-none">
                    <a href="<?= base_url('/') ?>" class="hover:text-[#123DFF] transition duration-200">Beranda</a>
                    <i class="fa-solid fa-chevron-right text-[8px] opacity-55"></i>
                    <span class="text-[#123DFF]">Katalog Properti</span>
                </nav>

                <!-- Headline -->
                <div class="flex flex-col gap-2">
                    <h1 class="text-3xl sm:text-4xl font-black text-[#0F172A] tracking-tight">Katalog Properti Surabaya</h1>
                    <p class="text-sm font-semibold text-[#475569] leading-relaxed">
                        Jelajahi berbagai pilihan properti premium dan eksklusif di wilayah terbaik Surabaya.
                    </p>
                </div>
            </div>
        </section>

        <!-- Search & Filter Card Section -->
        <section class="w-full py-6 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Glassmorphism Filter Box -->
                <div class="p-8 rounded-3xl relative overflow-hidden shadow-2xl border border-[rgba(120,160,255,0.30)]"
                     style="background: rgba(10, 22, 64, 0.68); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); box-shadow: 0 20px 48px -10px rgba(18,61,255,0.25);">
                    
                    <div class="absolute -right-16 -top-16 w-48 h-48 rounded-full bg-blue-500/10 blur-2xl pointer-events-none"></div>
                    <div class="absolute -left-16 -bottom-16 w-48 h-48 rounded-full bg-blue-300/10 blur-2xl pointer-events-none"></div>

                    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 relative z-10">
                        <!-- Search Input -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-[#DCE8FF] uppercase tracking-wider block ml-1 select-none" style="text-shadow: 0 1px 2px rgba(0,0,0,0.4)">Cari Kata Kunci</label>
                            <div class="relative group">
                                <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-[#123DFF] transition duration-200"></i>
                                <input type="text"
                                       x-model="searchQuery"
                                       placeholder="Galaxy Mall, Citraland..."
                                       class="w-full pl-11 pr-4 py-3.5 bg-white/95 text-[#1E3A8A] font-bold text-sm rounded-2xl border border-transparent outline-none transition-all duration-300 placeholder-slate-500 input-glow">
                            </div>
                        </div>

                        <!-- Kecamatan Filter -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-[#DCE8FF] uppercase tracking-wider block ml-1 select-none" style="text-shadow: 0 1px 2px rgba(0,0,0,0.4)">Kecamatan / Wilayah</label>
                            <div class="relative">
                                <i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <select x-model="searchKecamatan"
                                        class="w-full pl-11 pr-10 py-3.5 bg-white/95 text-[#1E3A8A] font-bold text-sm rounded-2xl border border-transparent outline-none transition-all duration-300 appearance-none input-glow cursor-pointer">
                                    <option value="" class="text-[#1E3A8A] font-bold">Semua Wilayah</option>
                                    <option value="Mulyorejo" class="text-[#1E3A8A] font-bold">Mulyorejo (Surabaya Timur)</option>
                                    <option value="Sambikerep" class="text-[#1E3A8A] font-bold">Sambikerep (Surabaya Barat)</option>
                                    <option value="Citraland" class="text-[#1E3A8A] font-bold">Citraland (Surabaya Barat)</option>
                                    <option value="Jambangan" class="text-[#1E3A8A] font-bold">Jambangan (Surabaya Selatan)</option>
                                    <option value="Tegalsari" class="text-[#1E3A8A] font-bold">Tegalsari (Surabaya Pusat)</option>
                                    <option value="Rungkut" class="text-[#1E3A8A] font-bold">Rungkut (Surabaya Timur)</option>
                                    <option value="Wonocolo" class="text-[#1E3A8A] font-bold">Wonocolo (Surabaya Selatan)</option>
                                    <option value="Gubeng" class="text-[#1E3A8A] font-bold">Gubeng (Surabaya Timur)</option>
                                    <option value="Wiyung" class="text-[#1E3A8A] font-bold">Wiyung (Surabaya Barat)</option>
                                    <option value="Kenjeran" class="text-[#1E3A8A] font-bold">Kenjeran (Surabaya Timur)</option>
                                    <option value="Sukomanunggal" class="text-[#1E3A8A] font-bold">Sukomanunggal (Surabaya Barat)</option>
                                    <option value="Gayungan" class="text-[#1E3A8A] font-bold">Gayungan (Surabaya Selatan)</option>
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none text-xs"></i>
                            </div>
                        </div>

                        <!-- Tipe Properti Filter -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-[#DCE8FF] uppercase tracking-wider block ml-1 select-none" style="text-shadow: 0 1px 2px rgba(0,0,0,0.4)">Tipe Properti</label>
                            <div class="relative">
                                <i class="fa-solid fa-house-chimney absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <select x-model="searchTypeProp"
                                        class="w-full pl-11 pr-10 py-3.5 bg-white/95 text-[#1E3A8A] font-bold text-sm rounded-2xl border border-transparent outline-none transition-all duration-300 appearance-none input-glow cursor-pointer">
                                    <option value="" class="text-[#1E3A8A] font-bold">Semua Tipe</option>
                                    <option value="rumah" class="text-[#1E3A8A] font-bold">Rumah Tinggal</option>
                                    <option value="apartemen" class="text-[#1E3A8A] font-bold">Apartemen</option>
                                    <option value="ruko" class="text-[#1E3A8A] font-bold">Rumah Toko (Ruko)</option>
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none text-xs"></i>
                            </div>
                        </div>

                        <!-- Rentang Harga Filter -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-black text-[#DCE8FF] uppercase tracking-wider block ml-1 select-none" style="text-shadow: 0 1px 2px rgba(0,0,0,0.4)">Rentang Harga</label>
                            <div class="relative">
                                <i class="fa-solid fa-tags absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <select x-model="searchHarga"
                                        class="w-full pl-11 pr-10 py-3.5 bg-white/95 text-[#1E3A8A] font-bold text-sm rounded-2xl border border-transparent outline-none transition-all duration-300 appearance-none input-glow cursor-pointer">
                                    <option value="" class="text-[#1E3A8A] font-bold">Semua Harga</option>
                                    <option value="0-1000000000" class="text-[#1E3A8A] font-bold">&lt; Rp 1 Milyar</option>
                                    <option value="1000000000-2000000000" class="text-[#1E3A8A] font-bold">Rp 1 M - Rp 2 M</option>
                                    <option value="2000000000-3500000000" class="text-[#1E3A8A] font-bold">Rp 2 M - Rp 3.5 M</option>
                                    <option value="3500000000-10000000000" class="text-[#1E3A8A] font-bold">&gt; Rp 3.5 Milyar</option>
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none text-xs"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Properties Section with anchor scroll id -->
        <section id="grid-header" class="w-full py-8 relative z-10 scroll-mt-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Main Properties Cards Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" x-show="!isLoading">
                    <?php foreach ($properti as $index => $p) : ?>
                        <div class="property-card-wrapper"
                             x-show="isPropertyVisible(<?= $p['id'] ?>)"
                             x-transition:enter="transition ease-out duration-400"
                             x-transition:enter-start="opacity-0 translate-y-3"
                             x-transition:enter-end="opacity-100 translate-y-0">
                            
                            <?= view('components/property_card', ['property' => $p, 'index' => $index]) ?>
                        </div>
                    <?php endforeach; ?>

                    <!-- Dynamic Empty State -->
                    <div class="col-span-full" 
                         x-cloak
                         x-show="filteredProperties.length === 0">
                        <div class="py-20 text-center glass-card-premium rounded-3xl max-w-2xl mx-auto border border-blue-200/40">
                            <div class="w-16 h-16 bg-blue-100/50 rounded-full flex items-center justify-center mx-auto mb-4 border border-blue-200/35">
                                <i class="fa-solid fa-house-circle-xmark text-3xl text-[#4F7DFF] animate-pulse"></i>
                            </div>
                            <h3 class="text-lg font-black text-[#0F172A] tracking-tight">Properti Tidak Ditemukan</h3>
                            <p class="text-[#475569] text-xs font-semibold mt-1.5 max-w-sm mx-auto leading-relaxed">
                                Tidak ada properti yang cocok dengan kriteria pencarian Anda. Coba ubah kata kunci atau bersihkan filter di atas.
                            </p>
                            <button @click="searchQuery = ''; searchKecamatan = ''; searchTypeProp = ''; searchHarga = ''"
                                    class="mt-6 px-6 py-2.5 bg-[#123DFF] hover:bg-[#4F7DFF] text-white font-extrabold text-xs uppercase tracking-widest rounded-xl transition duration-300 shadow-md">
                                Reset Semua Filter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Premium Skeleton Pulse Loader during transition page changes -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" x-show="isLoading" x-cloak>
                    <?php for ($i = 0; $i < 4; $i++): ?>
                    <div class="rounded-3xl overflow-hidden glass-card-premium p-6 space-y-5 animate-pulse">
                        <div class="w-full aspect-[4/3] bg-blue-100/40 border border-blue-200/20 rounded-2xl"></div>
                        <div class="space-y-2">
                            <div class="h-5 bg-blue-100/50 rounded-xl w-2/3"></div>
                            <div class="h-3 bg-blue-100/30 rounded-lg w-1/3"></div>
                        </div>
                        <div class="space-y-2 border-y border-slate-200/40 py-4">
                            <div class="h-4 bg-blue-100/30 rounded-lg w-full"></div>
                        </div>
                        <div class="h-12 bg-blue-100/45 rounded-2xl w-full"></div>
                    </div>
                    <?php endfor; ?>
                </div>

                <!-- Modern Premium Glassmorphism Pagination Bar -->
                <div class="flex justify-center items-center gap-2.5 mt-16 select-none relative z-10"
                     x-show="totalPages > 1"
                     x-cloak>
                    
                    <!-- Back Prev Button -->
                    <button @click="changePage(currentPage - 1)"
                            :disabled="currentPage === 1"
                            class="w-11 h-11 rounded-xl flex items-center justify-center border border-[rgba(120,160,255,0.20)] transition-all duration-300 active:scale-90 font-bold"
                            :class="currentPage === 1 ? 'opacity-40 cursor-not-allowed bg-slate-100/10 text-[#475569]' : 'bg-white/70 hover:bg-blue-50 text-[#123DFF] hover:border-[#4F7DFF] hover:shadow-[0_0_12px_rgba(120,160,255,0.25)]'">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    
                    <!-- Numerical page buttons dynamically mapped -->
                    <template x-for="page in totalPages" :key="page">
                        <button @click="changePage(page)"
                                class="w-11 h-11 rounded-xl flex items-center justify-center font-extrabold text-sm border transition-all duration-300 active:scale-90"
                                :class="currentPage === page ? 'text-white border-transparent shadow-lg shadow-blue-200' : 'bg-white/70 border-[rgba(120,160,255,0.20)] text-[#475569] hover:bg-blue-50 hover:text-[#123DFF] hover:border-[#4F7DFF]'"
                                :style="currentPage === page ? 'background: linear-gradient(135deg, #123DFF 0%, #4F7DFF 100%); border: none; box-shadow: 0 4px 14px rgba(18,61,255,0.25);' : ''"
                                x-text="page">
                        </button>
                    </template>
                    
                    <!-- Next Button -->
                    <button @click="changePage(currentPage + 1)"
                            :disabled="currentPage === totalPages"
                            class="w-11 h-11 rounded-xl flex items-center justify-center border border-[rgba(120,160,255,0.20)] transition-all duration-300 active:scale-90 font-bold"
                            :class="currentPage === totalPages ? 'opacity-40 cursor-not-allowed bg-slate-100/10 text-[#475569]' : 'bg-white/70 hover:bg-blue-50 text-[#123DFF] hover:border-[#4F7DFF] hover:shadow-[0_0_12px_rgba(120,160,255,0.25)]'">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                </div>

            </div>
        </section>
    </main>

    <!-- Modals -->
    <?= view('components/premium_modal') ?>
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