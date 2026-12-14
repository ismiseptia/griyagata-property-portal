<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'GriyaGata | Temukan Hunian Impian di Surabaya'; ?></title>
    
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
</head>

<body
    x-data="{
        openLogin: <?= (isset($_GET['login']) || session()->getFlashdata('error')) ? 'true' : 'false' ?>,
        mobileMenuOpen: false,
        showPremiumModal: false,
        selectedPropertyUrl: '',
        isPremium: <?= session()->get('is_premium') ? 'true' : 'false' ?>,
        searchQuery: '',
        searchKecamatan: '',
        searchTypeProp: '',
        searchHarga: '',
        openPropertyDetail(url) {
            if (this.isPremium) {
                window.location.href = url;
            } else {
                this.selectedPropertyUrl = url;
                this.showPremiumModal = true;
            }
        },
        shouldShowProperty(judul, lokasi, harga) {
            if (this.searchQuery) {
                const q = this.searchQuery.toLowerCase();
                if (!judul.toLowerCase().includes(q) && !lokasi.toLowerCase().includes(q)) return false;
            }
            if (this.searchKecamatan && !lokasi.toLowerCase().includes(this.searchKecamatan.toLowerCase())) return false;
            if (this.searchTypeProp) {
                const type = this.searchTypeProp;
                if (type === 'apartemen' && !judul.toLowerCase().includes('apartemen')) return false;
                if (type === 'rumah' && (judul.toLowerCase().includes('apartemen') || judul.toLowerCase().includes('ruko'))) return false;
                if (type === 'ruko' && !judul.toLowerCase().includes('ruko')) return false;
            }
            if (this.searchHarga) {
                const [min, max] = this.searchHarga.split('-').map(Number);
                if (harga < min || harga > max) return false;
            }
            return true;
        }
    }">

    <!-- Flash: Error -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="max-w-7xl mx-auto px-4 pt-6">
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700 flex items-center gap-3 text-sm font-semibold shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-lg text-red-400"></i>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Flash: Success -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="max-w-7xl mx-auto px-4 pt-6">
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700 flex items-center gap-3 text-sm font-semibold shadow-sm">
                <i class="fa-solid fa-circle-check text-lg text-emerald-500"></i>
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Admin Banner -->
    <?php if (session()->get('logged_in') && session()->get('role') === 'admin'): ?>
        <div class="max-w-7xl mx-auto px-4 pt-6">
            <div class="rounded-2xl border border-blue-100 bg-blue-50 p-5 text-blue-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-sm">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-user-shield text-xl text-blue-500 mt-0.5"></i>
                    <div>
                        <p class="font-bold text-sm">Mode Administrator Aktif</p>
                        <p class="text-xs text-blue-600/70 mt-0.5">Anda login sebagai Admin. Klik tombol untuk membuka dashboard.</p>
                    </div>
                </div>
                <a href="<?= base_url('admin/dashboard') ?>" class="inline-flex items-center justify-center rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs uppercase tracking-wider px-5 py-3 shadow-md shadow-blue-200 transition duration-300">
                    Buka Dashboard Admin
                </a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Navbar -->
    <?= view('components/navbar') ?>

    <!-- Hero Search -->
    <?= view('components/hero_search') ?>

    <!-- ============ MAIN ============ -->
    <main class="w-full flex flex-col relative overflow-hidden bg-[#EEF4FF]">



        <!-- Section 4: Property Catalog (Rekomendasi Properti) -->
        <section id="katalog-properti" class="w-full py-20 relative bg-gradient-to-b from-[#E5EFFF] via-[#EEF4FF] to-[#D5E5FF] overflow-hidden scroll-mt-24">
            <!-- Smooth glow blobs -->
            <div class="glow-blob w-[500px] h-[500px] top-12 left-[-150px] bg-[#7EA6FF] opacity-30 animate-float"></div>
            <div class="glow-blob w-[600px] h-[600px] bottom-10 right-[-150px] bg-[#4F7DFF] opacity-25"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-8">
                
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-slate-200" data-aos="fade-up">
                    <div>
                        <h3 class="text-2xl font-black text-[#0F172A] tracking-tight">Rekomendasi Properti di Surabaya</h3>
                        <p class="text-sm font-semibold text-[#475569] mt-0.5">Pilihan terlaris dan terbaik khusus untuk Anda.</p>
                    </div>
                    <a href="<?= base_url('properti') ?>"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-200 hover:border-blue-300 hover:bg-blue-50 text-[#475569] hover:text-[#123DFF] font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-sm active:scale-95">
                        Lihat Semua <i class="fa-solid fa-arrow-right text-[9px]"></i>
                    </a>
                </div>

                <?php
                $properties = [
                    ['harga'=>1850000000,'judul'=>'Rumah Minimalis Modern Dekat Galaxy Mall','lokasi'=>'Mulyorejo, Surabaya Timur','kamar_tidur'=>3,'kamar_mandi'=>2,'luas_tanah'=>90,'luas_bangunan'=>120],
                    ['harga'=>3200000000,'judul'=>'Hunian Eksklusif Citraland Cluster Northwest','lokasi'=>'Sambikerep, Surabaya Barat','kamar_tidur'=>4,'kamar_mandi'=>3,'luas_tanah'=>150,'luas_bangunan'=>200],
                    ['harga'=>950000000,'judul'=>'Rumah Nyaman Dekat Akses Tol Gunungsari','lokasi'=>'Jambangan, Surabaya Selatan','kamar_tidur'=>2,'kamar_mandi'=>1,'luas_tanah'=>72,'luas_bangunan'=>60],
                    ['harga'=>2400000000,'judul'=>'Apartemen Mewah Loft View City Center','lokasi'=>'Tegalsari, Surabaya Pusat','kamar_tidur'=>1,'kamar_mandi'=>1,'luas_tanah'=>0,'luas_bangunan'=>84],
                ];
                ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
                    <?php foreach($properties as $index => $p): ?>
                    <div class="property-card-wrapper"
                         x-show="shouldShowProperty('<?= esc($p['judul']) ?>', '<?= esc($p['lokasi']) ?>', <?= $p['harga'] ?>)"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-3"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <?= view('components/property_card', ['property'=>$p,'index'=>$index]) ?>
                    </div>
                    <?php endforeach; ?>

                    <!-- Empty state with glassmorphism -->
                    <div class="col-span-full" 
                         x-cloak
                         x-show="[...$el.parentElement.querySelectorAll('.property-card-wrapper')].every(el => el.style.display === 'none')">
                        <div class="py-16 text-center glass-card-premium rounded-3xl">
                            <i class="fa-solid fa-house-circle-xmark text-4xl text-[#7EA6FF] mb-3 block animate-pulse"></i>
                            <p class="text-[#0F172A] font-extrabold text-sm">Tidak ada properti yang cocok dengan pencarian Anda.</p>
                            <p class="text-[#475569] text-xs mt-1">Coba gunakan kata kunci atau filter yang berbeda.</p>
                        </div>
                    </div>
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

    <?= view('ajax_AI') ?>
</body>
</html>