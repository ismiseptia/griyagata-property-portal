<!-- Premium Upgrade Modal (Framer Motion / Spring style animation via Alpine.js) -->
<div x-show="showPremiumModal" 
     class="fixed inset-0 z-[100] flex items-center justify-center p-4 overflow-x-hidden overflow-y-auto"
     x-cloak>
    
    <!-- Backdrop Blur with Fade-in -->
    <div x-show="showPremiumModal" 
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="showPremiumModal = false"
         class="fixed inset-0 bg-slate-950/60 backdrop-blur-md transition-opacity">
    </div>

    <!-- Modal Box with Slide-Up/Scale Spring Animation -->
    <div x-show="showPremiumModal" 
         x-transition:enter="ease-out cubic-bezier(0.34, 1.56, 0.64, 1) duration-500"
         x-transition:enter-start="opacity-0 translate-y-12 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="ease-in duration-250"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="relative w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden z-10 p-8 text-center flex flex-col items-center"
         style="background: linear-gradient(165deg, #ffffff 0%, #EFF6FF 55%, #DBEAFE 100%); border: 1px solid rgba(191,219,254,0.50);">
        
        <!-- Close Button -->
        <button @click="showPremiumModal = false" 
                class="absolute top-6 right-6 w-9 h-9 flex items-center justify-center rounded-full bg-slate-50 hover:bg-red-50 hover:text-red-500 text-slate-400 transition-all duration-200 active:scale-90">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>

        <!-- Diamond Icon Badge (Spin / Glow effect) -->
        <div class="w-20 h-20 bg-gradient-to-tr from-amber-500/20 to-yellow-500/10 rounded-full flex items-center justify-center mb-6 relative animate-pulse">
            <span class="text-4xl filter drop-shadow-[0_0_10px_rgba(245,158,11,0.5)]">💎</span>
        </div>

        <!-- Title -->
        <h3 class="text-2xl font-black text-slate-900 mb-2">Akses Premium Diperlukan</h3>
        <p class="text-slate-500 text-sm font-medium leading-relaxed max-w-sm mb-6">
            Detail spesifikasi lengkap properti ini eksklusif untuk member Premium. Yuk, upgrade akunmu sekarang!
        </p>

        <!-- Perks List -->
        <div class="w-full bg-slate-50 border border-slate-100 rounded-2xl p-5 text-left mb-8 space-y-3.5">
            <h4 class="text-xs font-extrabold text-slate-400 uppercase tracking-widest mb-2 text-center">Keuntungan Akun Premium:</h4>
            
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 mt-0.5 w-5 h-5 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                    <i class="fa-solid fa-check text-[10px]"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-800">Spesifikasi Lengkap</p>
                    <p class="text-[11px] text-slate-500 font-medium">Buka data luas tanah, luas bangunan, daya listrik, dan kelengkapan legalitas.</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 mt-0.5 w-5 h-5 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                    <i class="fa-solid fa-check text-[10px]"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-800">Kontak WhatsApp Langsung Agen</p>
                    <p class="text-[11px] text-slate-500 font-medium">Kirim chat tanya jawab atau jadwalkan survey rumah dengan agen secara instan.</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 mt-0.5 w-5 h-5 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                    <i class="fa-solid fa-check text-[10px]"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-800">Rekomendasi Prioritas</p>
                    <p class="text-[11px] text-slate-500 font-medium">Dapatkan rekomendasi properti termurah dan promo khusus sebelum dipublikasikan umum.</p>
                </div>
            </div>
        </div>

        <!-- Buttons CTA -->
        <div class="w-full flex flex-col gap-3">
            <a :href="selectedPropertyUrl ? '<?= base_url('pricing') ?>?property_id=' + selectedPropertyUrl.split('/').pop() : '<?= base_url('pricing') ?>'" 
               class="w-full py-4 text-white font-extrabold text-sm uppercase tracking-wider rounded-2xl shadow-lg transition-all duration-300 flex items-center justify-center gap-2 active:scale-95"
               style="background: linear-gradient(135deg, #1E40AF 0%, #2563EB 50%, #60A5FA 100%); box-shadow: 0 6px 20px rgba(37,99,235,0.28);"
               onmouseover="this.style.background='linear-gradient(135deg,#1D4ED8 0%,#2563EB 60%,#93C5FD 100%)'; this.style.boxShadow='0 10px 30px rgba(37,99,235,0.38)';"
               onmouseout="this.style.background='linear-gradient(135deg,#1E40AF 0%,#2563EB 50%,#60A5FA 100%)'; this.style.boxShadow='0 6px 20px rgba(37,99,235,0.28)';">
                Upgrade ke Premium <i class="fa-solid fa-gem text-xs"></i>
            </a>
            <button @click="showPremiumModal = false" 
                    class="w-full py-3.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 font-extrabold text-xs uppercase tracking-widest rounded-2xl transition-all duration-300 active:scale-95">
                Mungkin Nanti
            </button>
        </div>
    </div>
</div>
