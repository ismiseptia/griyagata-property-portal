<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?? 'GriyaGata | Jual Beli Properti Jadi Mudah'; ?></title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        
        .bg-rumah123 { background-color: #1a438d; }
        .text-rumah123 { color: #1a438d; }
        
        /* Efek Kaca Transparan yang lebih modern */
        .search-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        
        /* Nav Link Animation */
        .nav-link { position: relative; transition: color 0.3s ease; }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0; height: 2px;
            bottom: 12px; left: 0;
            background-color: white;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; }

        /* Card Hover Effects */
        .property-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Floating Animation untuk Icon */
        .floating {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0px); }
        }

        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(to right, #ffffff, #93c5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-gray-50">

    <nav class="bg-rumah123 text-white sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-8">
                    <a href="<?= base_url('/') ?>" class="flex items-center gap-2 group cursor-pointer">
                        <div class="bg-white/20 p-2 rounded-lg group-hover:bg-white/40 transition-all">
                            <i class="fa-solid fa-house-chimney text-2xl group-hover:rotate-12 transition-transform"></i>
                        </div>
                        <span class="text-2xl font-extrabold tracking-tighter">GriyaGata</span>
                    </a>
                    <div class="hidden md:flex space-x-6 text-sm font-medium">
                        <a href="<?= base_url('properti?status=dijual') ?>" class="nav-link py-5">Dijual</a>
                        <a href="<?= base_url('properti?status=disewa') ?>" class="nav-link py-5">Disewa</a>
                        <a href="<?= base_url('properti?status=baru') ?>" class="nav-link py-5">Properti Baru</a>
                        <a href="<?= base_url('kalkulator-kpr') ?>" class="nav-link py-5">KPR</a>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <a href="<?= base_url('login') ?>" class="text-sm font-bold flex items-center gap-2 hover:opacity-80"><i class="fa-regular fa-user"></i> Akun</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="relative h-[550px] overflow-hidden">
        <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1600&q=80" 
             class="absolute inset-0 w-full h-full object-cover scale-105" alt="Hero">
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 to-transparent"></div>

        <div class="absolute inset-0 flex flex-col items-center justify-center px-4" data-aos="fade-up">
            <div class="w-full max-w-3xl search-container p-8 rounded-3xl text-white">
                <h2 class="text-3xl md:text-4xl font-black text-center mb-6 leading-tight gradient-text">
                    Jual Beli dan Sewa <br> Properti Jadi Mudah
                </h2>
                
                <div class="flex justify-center gap-8 mb-6 border-b border-white/10">
                    <button class="tab-active pb-3 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-1 after:bg-white">Dijual</button>
                    <button class="pb-3 opacity-60 hover:opacity-100 transition">Disewa</button>
                    <button class="pb-3 opacity-60 hover:opacity-100 transition">Properti Baru</button>
                </div>

                <form action="<?= base_url('properti/search') ?>" method="GET" class="flex bg-white rounded-2xl overflow-hidden p-2 shadow-inner">
                    <div class="flex-1 flex items-center px-4">
                        <i class="fa-solid fa-magnifying-glass text-blue-300"></i>
                        <input type="text" name="keyword" placeholder="Cari lokasi, area, atau developer..." 
                               class="w-full p-3 text-gray-800 focus:outline-none font-medium">
                    </div>
                    <button type="submit" class="bg-rumah123 px-10 py-3 rounded-xl font-bold hover:bg-blue-800 transition-all active:scale-95">Cari</button>
                </form>
            </div>
        </div>
    </header>

    <section class="max-w-4xl mx-auto -mt-12 relative z-10 px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php 
            // Array tools disesuaikan untuk POV User biasa
            $tools = [
                ['icon' => 'custom-svg', 'label' => 'Pasang Iklan', 'link' => base_url('/pasang-iklan')],
                ['icon' => 'fa-calculator', 'label' => 'Kalkulator KPR', 'link' => base_url('kpr')],
                ['icon' => 'fa-robot', 'label' => 'Konsultasi AI', 'link' => base_url('asisten-ai')],
                ['icon' => 'fa-ellipsis', 'label' => 'Lainnya', 'link' => '#'],
            ];
            foreach($tools as $index => $tool): ?>
            <a href="<?= $tool['link'] ?>" class="bg-white p-4 rounded-2xl shadow-xl border border-gray-50 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-blue-50 transition-all duration-300 group"
                 data-aos="zoom-in" data-aos-delay="<?= $index * 50 ?>">
                <div class="w-12 h-12 bg-blue-50 text-rumah123 rounded-2xl flex items-center justify-center mb-3 group-hover:scale-110 group-hover:bg-rumah123 group-hover:text-white transition-all floating">
                    
                    <?php if ($tool['icon'] === 'custom-svg'): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                            <path d="M4 10.5V20a1 1 0 0 0 1 1h5"/>
                            <path d="M22 10.5V13"/>
                            <path d="M22 12l-9.5-8.5a.75.75 0 0 0-1 0L2 12"/>
                            <circle cx="16.5" cy="16.5" r="4.5" class="fill-blue-50 group-hover:fill-rumah123 transition-colors duration-300"/>
                            <line x1="19.5" y1="19.5" x2="22.5" y2="22.5" stroke-width="2.5"/>
                        </svg>
                    <?php else: ?>
                        <i class="fa-solid <?= $tool['icon'] ?> text-lg"></i>
                    <?php endif; ?>

                </div>
                <span class="text-[10px] font-extrabold text-gray-600 uppercase tracking-tighter"><?= $tool['label'] ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <main class="max-w-7xl mx-auto py-20 px-4">
        
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-3xl p-6 flex items-center justify-between mb-16 cursor-pointer hover:shadow-2xl hover:scale-[1.01] transition-all text-white"
             data-aos="fade-right">
            <div class="flex items-center gap-6">
                <div class="bg-white/20 p-4 rounded-2xl backdrop-blur-md">
                    <i class="fa-solid fa-map-location-dot text-4xl"></i>
                </div>
                <div>
                    <h4 class="font-black text-xl">Peta Harga Properti</h4>
                    <p class="text-sm text-blue-100">Pantau fluktuasi harga properti di wilayah favoritmu secara real-time.</p>
                </div>
            </div>
            <div class="bg-white/10 p-3 rounded-full">
                <i class="fa-solid fa-chevron-right"></i>
            </div>
        </div>

        <div class="flex justify-between items-end mb-8" data-aos="fade-up">
            <div>
                <span class="text-blue-600 font-bold text-sm uppercase tracking-widest">Pilihan Terbaik</span>
                <h3 class="text-3xl font-black text-gray-900">Rekomendasi Eksklusif</h3>
            </div>
            <a href="<?= base_url('properti') ?>" class="text-rumah123 font-bold text-sm flex items-center gap-2 hover:gap-3 transition-all">Lihat Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <?php if (!empty($properties)): foreach ($properties as $index => $p): ?>
            <div class="property-card bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 group"
                 data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                <div class="relative h-56 overflow-hidden">
                    <img src="<?= base_url('img/' . $p['gambar']) ?>" class="w-full h-full object-cover transition duration-700 group-hover:scale-110" alt="Rumah">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur text-rumah123 text-[10px] font-black px-3 py-1 rounded-full shadow-lg">NEW PROPERTY</div>
                    <button class="absolute top-4 right-4 bg-black/20 backdrop-blur text-white p-2 rounded-full hover:bg-red-500 transition-colors">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                </div>
                <div class="p-6">
                    <p class="text-2xl font-black text-rumah123 mb-1">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                    <p class="text-[11px] text-green-600 font-bold mb-4 flex items-center gap-1">
                        <i class="fa-solid fa-chart-line"></i> Cicilan Rp 2 Juta/bln
                    </p>
                    <h4 class="text-base font-bold text-gray-800 truncate mb-1"><?= $p['judul'] ?></h4>
                    <p class="text-xs text-gray-400 flex items-center gap-1 mb-6"><i class="fa-solid fa-location-dot"></i> <?= $p['lokasi'] ?></p>
                    
                    <div class="flex items-center justify-between text-gray-500 text-xs border-t pt-4">
                        <div class="flex gap-3">
                            <span title="Kamar Tidur"><i class="fa-solid fa-bed text-blue-400"></i> <?= $p['kamar_tidur'] ?></span>
                            <span title="Kamar Mandi"><i class="fa-solid fa-bath text-blue-400"></i> <?= $p['kamar_mandi'] ?></span>
                            <span title="Luas Tanah"><i class="fa-solid fa-maximize text-blue-400"></i> <?= $p['luas_tanah'] ?>m²</span>
                        </div>
                        <i class="fa-solid fa-circle-check text-blue-500"></i>
                    </div>
                </div>
            </div>
            <?php endforeach; else: ?>
                <div class="col-span-4 text-center py-20 bg-white rounded-3xl border-2 border-dashed border-gray-200" data-aos="fade-in">
                    <i class="fa-regular fa-folder-open text-5xl text-gray-200 mb-4"></i>
                    <p class="text-gray-400 font-medium italic">Belum ada properti untuk ditampilkan.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <?= view('components/footer') ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-back'
        });
    </script>
</body>
</html>