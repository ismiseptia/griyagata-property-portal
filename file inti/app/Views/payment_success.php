<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - GriyaGata</title>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #EEF4FF;
            color: #0F172A;
        }
        .success-glow {
            box-shadow: 0 20px 50px rgba(37, 99, 235, 0.15), 0 0 120px rgba(37, 99, 235, 0.05);
        }
        .property-badge {
            background: linear-gradient(135deg, #1E3A8A, #3B82F6);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center py-12 px-4 relative overflow-hidden">
    
    <!-- Premium background glowing details -->
    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] rounded-full bg-blue-400/10 blur-[150px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-[600px] h-[600px] rounded-full bg-blue-600/10 blur-[150px] pointer-events-none"></div>

    <div class="success-glow bg-white rounded-3xl p-8 md:p-10 max-w-2xl w-full border border-blue-100/50 text-center relative z-10">
        
        <!-- Status Badge -->
        <div class="w-20 h-20 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner animate-bounce">
            <i class="fa-solid fa-circle-check text-4xl"></i>
        </div>

        <span class="px-4 py-1.5 bg-emerald-100 text-emerald-700 font-extrabold text-xs uppercase tracking-widest rounded-full mb-4 inline-block">
            Pembayaran Selesai
        </span>

        <?php if (!empty($type) && $type === 'upgrade'): ?>
            <!-- --- UPGRADE PREMIUM SUCCESS SCREEN --- -->
            <h1 class="text-3xl font-black text-slate-900 tracking-tight mt-4 mb-2">
                Selamat! Akun Premium Anda Kini Aktif 👑
            </h1>
            <p class="text-slate-500 font-medium mb-8 max-w-md mx-auto">
                Terima kasih atas pembayaran Anda. Sekarang Anda dapat mengakses informasi eksklusif dan menghubungi agen secara langsung.
            </p>

            <!-- Premium Property Card Details Unlocked -->
            <?php if (!empty($property)): ?>
                <div class="text-left bg-slate-50 rounded-2xl p-5 border border-slate-200/60 mb-8">
                    <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-gem text-blue-600"></i> Properti Premium yang Baru Saja Diaktifkan
                    </h3>
                    
                    <div class="flex flex-col sm:flex-row gap-5">
                        <!-- Image Container -->
                        <div class="w-full sm:w-44 h-32 rounded-xl overflow-hidden shrink-0 relative shadow-sm border border-slate-100 bg-[#EEF4FF]">
                            <?php
                            $subImages = [
                                'https://images.unsplash.com/photo-1600585154340-be6199f7d009?auto=format&fit=crop&w=600&q=80',
                                'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=600&q=80',
                                'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?auto=format&fit=crop&w=600&q=80',
                                'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80',
                            ];
                            $gambar = $property['gambar'] ?? '';
                            $imgSrc = '';
                            if (!empty($gambar) && $gambar !== 'default.jpg') {
                                if (filter_var($gambar, FILTER_VALIDATE_URL)) {
                                    $imgSrc = $gambar;
                                } else {
                                    if (file_exists(FCPATH . 'uploads/properti/' . $gambar)) {
                                        $imgSrc = base_url('uploads/properti/' . $gambar);
                                    } elseif (file_exists(FCPATH . 'uploads/property_photos/' . $gambar)) {
                                        $imgSrc = base_url('uploads/property_photos/' . $gambar);
                                    } elseif (file_exists(FCPATH . 'uploads/' . $gambar)) {
                                        $imgSrc = base_url('uploads/' . $gambar);
                                    } else {
                                        $imgSrc = 'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=800&q=80';
                                    }
                                }
                            } else {
                                $imgSrc = 'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=800&q=80';
                            }
                            ?>
                            <img src="<?= $imgSrc ?>" alt="Premium Property" class="w-full h-full object-cover select-none pointer-events-none">
                            <span class="absolute top-2 left-2 px-2.5 py-1 text-[9px] font-black text-white rounded-md tracking-wider uppercase property-badge shadow-sm">
                                Premium
                            </span>
                        </div>
                        
                        <!-- Property Specs Info -->
                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-base font-extrabold text-slate-900 leading-tight mb-1">
                                    <?= esc($property['judul']) ?>
                                </h4>
                                <p class="text-xs text-slate-500 font-medium flex items-center gap-1 mb-2">
                                    <i class="fa-solid fa-location-dot text-slate-400"></i> <?= esc($property['lokasi']) ?>
                                </p>
                                <div class="text-lg font-black text-blue-600 mb-3">
                                    Rp <?= number_format($property['harga'], 0, ',', '.') ?>
                                </div>
                            </div>
                            
                            <!-- Specs Details Grid -->
                            <div class="grid grid-cols-2 gap-y-2 gap-x-4 border-t border-slate-200/50 pt-3 text-[11px] font-bold text-slate-600">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-arrows-up-down-left-right text-slate-400 w-4"></i>
                                    <span>LT: <?= esc($property['luas_tanah']) ?> m² / LB: <?= esc($property['luas_bangunan']) ?> m²</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-file-contract text-slate-400 w-4"></i>
                                    <span class="truncate"><?= esc($property['sertifikat'] ?? 'SHM - Sertifikat Hak Milik') ?></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-bed text-slate-400 w-4"></i>
                                    <span>K. Tidur: <?= esc($property['kamar_tidur']) ?></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-bath text-slate-400 w-4"></i>
                                    <span>K. Mandi: <?= esc($property['kamar_mandi']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CTA Button to direct premium detail -->
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="<?= base_url('properti/premium/detail/' . ($property['id'] ?? 1)) ?>" 
                       class="inline-flex items-center justify-center gap-2 px-8 py-4 text-white font-extrabold text-sm uppercase tracking-wider rounded-2xl shadow-lg transition duration-300 active:scale-95 hover:opacity-95"
                       style="background: linear-gradient(135deg, #123DFF, #4F7DFF); box-shadow: 0 6px 20px rgba(18,61,255,0.25);">
                        Buka Detail Lengkap Properti Ini <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    <a href="<?= base_url('properti') ?>" 
                       class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-sm uppercase tracking-wider rounded-2xl transition duration-300">
                        Kembali ke Katalog
                    </a>
                </div>

            <?php else: ?>
                <!-- Minimal Fallback CTA -->
                <div class="flex gap-3 justify-center">
                    <a href="<?= base_url('properti') ?>" class="inline-flex items-center justify-center gap-2 px-8 py-4 text-white font-extrabold text-sm uppercase tracking-wider rounded-2xl shadow-lg transition duration-300" style="background: linear-gradient(135deg, #123DFF, #4F7DFF);">
                        Jelajahi Katalog Properti
                    </a>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- --- PASANG IKLAN SUCCESS SCREEN (RETAIN EXISTING) --- -->
            <h1 class="text-3xl font-black text-slate-900 tracking-tight mt-4 mb-2">
                Terima kasih!
            </h1>
            <p class="text-slate-500 font-medium mb-8 max-w-md mx-auto">
                Pembayaran Anda telah berhasil diproses. Silakan lanjutkan ke upload data properti untuk menyelesaikan pemasangan iklan atau kembali ke dashboard.
            </p>
            
            <?php if (!empty($orderId)): ?>
                <p class="text-sm font-semibold text-slate-700 mb-6 bg-slate-50 w-fit mx-auto px-4 py-2 rounded-xl border border-slate-100">
                    Order ID: <span class="font-extrabold text-blue-600"><?= esc($orderId) ?></span>
                </p>
            <?php endif ?>

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <?php if (!empty($package) && !empty($amount)): ?>
                    <a href="<?= base_url('pasang-iklan?step=4&package=' . urlencode($package) . '&amount=' . intval($amount)) ?>" 
                       class="inline-flex items-center justify-center gap-2 px-8 py-4 text-white font-extrabold text-sm uppercase tracking-wider rounded-2xl shadow-lg transition duration-300"
                       style="background: linear-gradient(135deg, #123DFF, #4F7DFF); box-shadow: 0 6px 20px rgba(18,61,255,0.25);">
                        Lanjut Upload Data Properti <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                <?php endif; ?>
                <a href="<?= base_url('/') ?>" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-sm uppercase tracking-wider rounded-2xl transition duration-300">
                    Kembali ke Beranda
                </a>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>
