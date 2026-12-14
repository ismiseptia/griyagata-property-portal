<button onclick="openPropertyModal()" class="w-full bg-white text-blue-900 font-bold py-3 rounded-lg flex items-center justify-center gap-2 hover:bg-blue-50 transition shadow-sm">
    <i class="fa-solid fa-house-chimney"></i>
    Carikan Properti
</button>

<div id="propertyModal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4 transition-all">
    
    <div class="bg-white rounded-2xl w-full max-w-[500px] overflow-hidden shadow-2xl relative flex flex-col animate-in fade-in zoom-in duration-300">
        
        <div class="relative bg-[#1a458e] p-6 text-white overflow-hidden">
            <button onclick="closePropertyModal()" class="absolute right-4 top-4 text-white/70 hover:text-white text-2xl z-20">
                <i class="fa-solid fa-xmark"></i>
            </button>
            
            <h2 class="text-xl font-bold mb-3 relative z-10">Bantu Carikan Properti</h2>
            
            <div class="flex items-start gap-3 bg-white/10 backdrop-blur-md p-3 rounded-xl border border-white/20 relative z-10 mr-12">
                <div class="bg-yellow-400 text-blue-900 p-1 rounded-md mt-1 flex-shrink-0">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                </div>
                <p class="text-[13px] leading-snug">
                    Susah cari properti? Tim **GriyaGata** siap bantu cari properti baru dari <span class="bg-blue-500 px-1 rounded text-[10px] font-bold uppercase tracking-wider">Official Developer</span>
                </p>
            </div>

            <div class="absolute -right-2 -bottom-2 opacity-40 select-none pointer-events-none">
                <i class="fa-solid fa-city text-7xl"></i>
            </div>
        </div>

        <div class="p-6 space-y-6 max-h-[75vh] overflow-y-auto">
            
            <div>
                <label class="block text-sm font-bold text-gray-800 mb-2">Saya ingin <span class="text-red-500">*</span></label>
                <div class="flex gap-2">
                    <button class="px-6 py-2 border-2 border-blue-600 bg-blue-50 text-blue-700 rounded-lg font-bold text-sm">Beli</button>
                    <button class="px-6 py-2 border-2 border-gray-200 text-gray-400 rounded-lg font-bold text-sm hover:border-gray-300 transition">Sewa</button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-800 mb-2">
                    Properti yang saya inginkan <span class="text-gray-400 font-normal italic text-xs">*Bisa pilih lebih dari 1</span>
                </label>
                <div class="flex flex-wrap gap-2">
                    <button class="px-4 py-2 border-2 border-blue-600 bg-blue-50 text-blue-700 rounded-full font-semibold text-sm">Rumah</button>
                    <button class="px-4 py-2 border-2 border-gray-200 text-gray-400 rounded-full font-semibold text-sm hover:border-gray-300 transition">Apartemen</button>
                    <div class="relative">
                        <select class="appearance-none pl-4 pr-10 py-2 border-2 border-gray-200 text-gray-500 rounded-full font-semibold text-sm bg-white outline-none cursor-pointer">
                            <option>Semua tipe properti</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-[10px] text-gray-400"></i>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-800 mb-2">Lokasi Properti <span class="text-red-500">*</span></label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Masukkan nama area/kota" class="w-full pl-11 pr-4 py-3 border-2 border-gray-100 rounded-xl focus:border-blue-500 bg-gray-50 outline-none transition placeholder:text-gray-400">
                </div>
                <div class="flex flex-wrap gap-2 mt-3">
                    <button class="px-3 py-1.5 bg-blue-50 text-blue-600 text-xs font-semibold rounded-md hover:bg-blue-100 transition">Tangerang</button>
                    <button class="px-3 py-1.5 bg-blue-50 text-blue-600 text-xs font-semibold rounded-md hover:bg-blue-100 transition">Tangerang Selatan</button>
                    <button class="px-3 py-1.5 bg-blue-50 text-blue-600 text-xs font-semibold rounded-md hover:bg-blue-100 transition">Jakarta Selatan</button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-800 mb-2">Kisaran Harga Properti <span class="text-red-500">*</span></label>
                <div class="flex items-center gap-2">
                    <div class="flex-1 flex items-center border-2 border-gray-100 rounded-xl overflow-hidden bg-gray-50 focus-within:border-blue-400 transition">
                        <span class="bg-gray-200/50 px-3 py-3 text-gray-500 text-sm font-medium border-r border-gray-200">Rp</span>
                        <input type="number" value="0" class="w-full px-3 py-3 bg-transparent outline-none text-sm font-semibold">
                    </div>
                    <span class="text-gray-300">—</span>
                    <div class="flex-1 flex items-center border-2 border-gray-100 rounded-xl overflow-hidden bg-gray-50 focus-within:border-blue-400 transition">
                        <span class="bg-gray-200/50 px-3 py-3 text-gray-500 text-sm font-medium border-r border-gray-200">Rp</span>
                        <input type="number" value="0" class="w-full px-3 py-3 bg-transparent outline-none text-sm font-semibold">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-2">Nama <span class="text-red-500">*</span></label>
                    <input type="text" placeholder="Nama" class="w-full px-4 py-3 border-2 border-gray-100 rounded-xl bg-gray-50 focus:border-blue-500 outline-none transition placeholder:text-gray-400">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-2">Nomor Telepon <span class="text-red-500">*</span></label>
                    <div class="flex border-2 border-gray-100 rounded-xl overflow-hidden bg-gray-50 focus-within:border-blue-500 transition">
                        <div class="flex items-center px-3 border-r border-gray-200 bg-gray-200/30 gap-1 cursor-pointer">
                            <span class="text-sm font-bold">+62</span>
                            <i class="fa-solid fa-chevron-down text-[8px] mt-0.5"></i>
                        </div>
                        <input type="tel" placeholder="Telepon" class="w-full px-4 py-3 bg-transparent outline-none text-sm">
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="bg-white p-2 rounded-lg shadow-sm">
                        <i class="fa-solid fa-calculator text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-blue-900">Beli Properti Lebih Mudah dengan KPR</p>
                        <p class="text-[10px] text-blue-700/70">KPR Konvensional • Syariah • Take Over</p>
                    </div>
                </div>
                <input type="checkbox" checked class="w-5 h-5 accent-blue-600 rounded">
            </div>

            <label class="flex items-start gap-3 cursor-pointer group">
                <input type="checkbox" class="mt-1 w-5 h-5 accent-blue-600 rounded">
                <span class="text-[11px] text-gray-500 leading-relaxed group-hover:text-gray-700">
                    Saya setuju dengan <a href="#" class="text-blue-600 font-bold hover:underline">Kebijakan Privasi GriyaGata</a> serta memberikan otorisasi kepada partner bank.
                </span>
            </label>
        </div>

        <div class="p-6 border-t border-gray-50 bg-gray-50/50">
            <button disabled class="w-full bg-gray-200 text-gray-400 font-extrabold py-4 rounded-xl transition shadow-inner cursor-not-allowed">
                Kirim
            </button>
        </div>
    </div>
</div>

<script>
    function openPropertyModal() {
        const modal = document.getElementById('propertyModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closePropertyModal() {
        const modal = document.getElementById('propertyModal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Menutup modal jika klik di luar area modal
    window.onclick = function(event) {
        const modal = document.getElementById('propertyModal');
        if (event.target == modal) {
            closePropertyModal();
        }
    }
</script>