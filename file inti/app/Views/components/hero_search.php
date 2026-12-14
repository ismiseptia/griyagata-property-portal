<!-- Hero Search Section — Soft Blue Premium -->
<header class="relative overflow-hidden min-h-[580px] flex items-center justify-center py-20 px-4"
        style="background: linear-gradient(165deg, #123DFF 0%, #4F7DFF 50%, #7EA6FF 100%);">

    <!-- Background Image (soft overlay) -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1600585154340-be6199f7d009?auto=format&fit=crop&w=1920&q=80"
             alt="Luxury Home"
             class="w-full h-full object-cover object-center opacity-20 scale-105 select-none pointer-events-none" />
        <!-- Soft gradient overlay for blending perfectly into the Feature Section -->
        <div class="absolute inset-0" style="background: linear-gradient(to bottom, rgba(18,61,255,0.80) 0%, rgba(79,125,255,0.45) 55%, #EEF4FF 100%); border-bottom: none;"></div>
    </div>

    <!-- Decorative blobs -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] rounded-full opacity-35 blur-[120px] pointer-events-none animate-float"
         style="background: radial-gradient(circle, #7EA6FF, transparent 70%);"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] rounded-full opacity-30 blur-[100px] pointer-events-none"
         style="background: radial-gradient(circle, #123DFF, transparent 70%);"></div>
    <div class="absolute bottom-0 right-1/3 w-64 h-64 rounded-full opacity-15 blur-3xl pointer-events-none"
         style="background: radial-gradient(circle, #EEF4FF, transparent 60%);"></div>

    <!-- Content -->
    <div class="relative z-10 w-full max-w-4xl mx-auto flex flex-col items-center text-center"
         data-aos="fade-up" data-aos-duration="900">

        <!-- Badge -->
        <span class="inline-flex items-center gap-2 px-4 py-1.5 mb-6 rounded-full text-[11px] font-extrabold uppercase tracking-widest text-blue-100"
              style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.22); backdrop-filter: blur(8px);">
            <i class="fa-solid fa-star text-[9px] text-[#7EA6FF] animate-pulse"></i> Platform Properti #1 Surabaya
        </span>

        <!-- Headline -->
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-black text-white tracking-tight leading-tight mb-5">
            Temukan
            <span class="text-transparent bg-clip-text"
                  style="background-image: linear-gradient(90deg, #FFFFFF, #B9E6FF);">Hunian Impian</span>
            <br class="hidden sm:inline">di Surabaya
        </h1>
        <p class="text-blue-100 text-base sm:text-lg font-medium max-w-xl mb-10 leading-relaxed opacity-95">
            Cari properti premium, strategis, dan eksklusif di wilayah terbaik Surabaya.
        </p>

        <!-- Search Card (Clean Glassmorphism - High Legibility) -->
        <form action="<?= base_url('properti') ?>" method="get" class="w-full">
            <div class="w-full rounded-3xl p-6 md:p-8 shadow-2xl"
                 style="background: rgba(10, 22, 64, 0.62); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid rgba(120, 160, 255, 0.35); box-shadow: 0 20px 50px rgba(0, 0, 0, 0.30);">

                <!-- TOP ROW: Main Search Input -->
                <div class="relative mb-5 group">
                    <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-[#123DFF] transition-colors duration-300 text-lg pointer-events-none"></i>
                    <input id="hero-search-input"
                           type="text"
                           name="q"
                           placeholder="Cari lokasi, nama properti, atau kata kunci..."
                           autocomplete="off"
                           x-model="searchQuery"
                           class="input-glow w-full pl-14 pr-5 py-5 rounded-full text-base font-bold outline-none transition-all duration-300 placeholder-slate-500 text-[#1E3A8A]"
                           style="background: rgba(255, 255, 255, 0.98); border: 1.5px solid rgba(120, 160, 255, 0.30); box-shadow: inset 0 2px 4px rgba(0,0,0,0.06);" />
                </div>

                <!-- BOTTOM ROW: 3 Filter Dropdowns & Cari Button -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <!-- Pilih Lokasi -->
                    <div class="relative flex flex-col px-5 py-3.5 rounded-2xl text-left transition-all duration-300 hover:border-[#7EA6FF] hover:bg-white/20 hover:shadow-[0_0_15px_rgba(120,160,255,0.25)] cursor-pointer"
                         style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(120, 160, 255, 0.28);"
                         :style="searchKecamatan ? 'border-color: rgba(120,160,255,0.6); background: rgba(255,255,255,0.22);' : ''">
                        <label class="text-[10px] font-black uppercase tracking-widest text-[#DCE8FF] mb-1" style="text-shadow: 0 1px 2px rgba(0,0,0,0.5);">Pilih Lokasi</label>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-location-dot text-[#7EA6FF] text-sm shrink-0"></i>
                            <select name="lokasi"
                                    x-model="searchKecamatan"
                                    class="w-full bg-transparent text-sm font-extrabold text-white appearance-none outline-none cursor-pointer pr-5"
                                    style="text-shadow: 0 1px 2px rgba(0,0,0,0.5);">
                                <option value="" class="text-[#1E3A8A] font-semibold bg-white">Semua Kecamatan</option>
                                <option value="Tegalsari" class="text-[#1E3A8A] font-semibold bg-white">Tegalsari</option>
                                <option value="Genteng" class="text-[#1E3A8A] font-semibold bg-white">Genteng</option>
                                <option value="Gubeng" class="text-[#1E3A8A] font-semibold bg-white">Gubeng</option>
                                <option value="Wonokromo" class="text-[#1E3A8A] font-semibold bg-white">Wonokromo</option>
                                <option value="Rungkut" class="text-[#1E3A8A] font-semibold bg-white">Rungkut</option>
                                <option value="Sukolilo" class="text-[#1E3A8A] font-semibold bg-white">Sukolilo</option>
                                <option value="Mulyorejo" class="text-[#1E3A8A] font-semibold bg-white">Mulyorejo</option>
                                <option value="Wiyung" class="text-[#1E3A8A] font-semibold bg-white">Wiyung</option>
                                <option value="Sambikerep" class="text-[#1E3A8A] font-semibold bg-white">Sambikerep</option>
                            </select>
                            <i class="fa-solid fa-chevron-down text-blue-200 text-[9px] absolute right-5 pointer-events-none"></i>
                        </div>
                    </div>

                    <!-- Tipe Properti -->
                    <div class="relative flex flex-col px-5 py-3.5 rounded-2xl text-left transition-all duration-300 hover:border-[#7EA6FF] hover:bg-white/20 hover:shadow-[0_0_15px_rgba(120,160,255,0.25)] cursor-pointer"
                         style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(120, 160, 255, 0.28);"
                         :style="searchTypeProp ? 'border-color: rgba(120,160,255,0.6); background: rgba(255,255,255,0.22);' : ''">
                        <label class="text-[10px] font-black uppercase tracking-widest text-[#DCE8FF] mb-1" style="text-shadow: 0 1px 2px rgba(0,0,0,0.5);">Tipe Properti</label>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-building text-[#7EA6FF] text-sm shrink-0"></i>
                            <select name="tipe"
                                    x-model="searchTypeProp"
                                    class="w-full bg-transparent text-sm font-extrabold text-white appearance-none outline-none cursor-pointer pr-5"
                                    style="text-shadow: 0 1px 2px rgba(0,0,0,0.5);">
                                <option value="" class="text-[#1E3A8A] font-semibold bg-white">Semua Tipe</option>
                                <option value="rumah" class="text-[#1E3A8A] font-semibold bg-white">Rumah Tinggal</option>
                                <option value="apartemen" class="text-[#1E3A8A] font-semibold bg-white">Apartemen</option>
                                <option value="ruko" class="text-[#1E3A8A] font-semibold bg-white">Ruko / Shophouse</option>
                            </select>
                            <i class="fa-solid fa-chevron-down text-blue-200 text-[9px] absolute right-5 pointer-events-none"></i>
                        </div>
                    </div>

                    <!-- Kisaran Harga -->
                    <div class="relative flex flex-col px-5 py-3.5 rounded-2xl text-left transition-all duration-300 hover:border-[#7EA6FF] hover:bg-white/20 hover:shadow-[0_0_15px_rgba(120,160,255,0.25)] cursor-pointer"
                         style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(120, 160, 255, 0.28);"
                         :style="searchHarga ? 'border-color: rgba(120,160,255,0.6); background: rgba(255,255,255,0.22);' : ''">
                        <label class="text-[10px] font-black uppercase tracking-widest text-[#DCE8FF] mb-1" style="text-shadow: 0 1px 2px rgba(0,0,0,0.5);">Kisaran Harga</label>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-tags text-[#7EA6FF] text-sm shrink-0"></i>
                            <select name="harga"
                                    x-model="searchHarga"
                                    class="w-full bg-transparent text-sm font-extrabold text-white appearance-none outline-none cursor-pointer pr-5"
                                    style="text-shadow: 0 1px 2px rgba(0,0,0,0.5);">
                                <option value="" class="text-[#1E3A8A] font-semibold bg-white">Semua Harga</option>
                                <option value="0-1000000000" class="text-[#1E3A8A] font-semibold bg-white">&lt; 1 Miliar</option>
                                <option value="1000000000-3000000000" class="text-[#1E3A8A] font-semibold bg-white">1 – 3 Miliar</option>
                                <option value="3000000000-5000000000" class="text-[#1E3A8A] font-semibold bg-white">3 – 5 Miliar</option>
                                <option value="5000000000-999999999999" class="text-[#1E3A8A] font-semibold bg-white">&gt; 5 Miliar</option>
                            </select>
                            <i class="fa-solid fa-chevron-down text-blue-200 text-[9px] absolute right-5 pointer-events-none"></i>
                        </div>
                    </div>

                    <!-- Tombol Cari -->
                    <button type="submit"
                            class="flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl text-sm font-black text-white transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#4F7DFF] hover:border-[#7EA6FF] hover:shadow-[0_0_12px_rgba(120,160,255,0.5)] active:scale-95 cursor-pointer shadow-lg"
                            style="background: linear-gradient(135deg, #123DFF 0%, #4F7DFF 100%); border: 1px solid rgba(120, 160, 255, 0.40); text-shadow: 0 1px 2px rgba(0,0,0,0.4); box-shadow: 0 4px 15px rgba(18, 61, 255, 0.35);">
                        <i class="fa-solid fa-magnifying-glass"></i> Cari Properti
                    </button>

                </div>
            </div>
        </form>

        <!-- Popular Search Tags -->
        <div class="mt-7 flex flex-wrap justify-center gap-2.5">
            <span class="text-xs text-[#DCE8FF] font-black uppercase tracking-wider self-center mr-1" style="text-shadow: 0 1px 2px rgba(0,0,0,0.4);">Populer:</span>
            <?php foreach(['Rungkut','Mulyorejo','Citraland','Tegalsari','Gubeng'] as $tag): ?>
            <button @click="window.location.href = '<?= base_url('properti') ?>?lokasi=' + encodeURIComponent('<?= $tag ?>')"
                    class="px-4 py-2 rounded-full text-xs font-black text-white transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#4F7DFF] hover:border-[#7EA6FF] hover:shadow-[0_0_12px_rgba(120,160,255,0.5)] cursor-pointer"
                    style="background: rgba(10, 22, 64, 0.65); border: 1px solid rgba(120, 160, 255, 0.40); text-shadow: 0 1px 2px rgba(0,0,0,0.4); box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                <?= $tag ?>
            </button>
            <?php endforeach; ?>
        </div>

    </div>
</header>
