<!-- Multi-Role Login System GriyaGata -->
<div x-show="openLogin" 
     class="fixed inset-0 z-[100] overflow-hidden" 
     x-cloak>
    
    <div class="absolute inset-0 overflow-hidden">
        <!-- Backdrop Blur -->
        <div x-show="openLogin" 
             x-transition:enter="ease-in-out duration-500" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in-out duration-500" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             @click="openLogin = false"
             class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity">
        </div>

        <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
            <!-- Panel Utama Slide-In -->
            <div x-show="openLogin" 
                 x-transition:enter="transform transition ease-in-out duration-500" 
                 x-transition:enter-start="translate-x-full" 
                 x-transition:enter-end="translate-x-0" 
                 x-transition:leave="transform transition ease-in-out duration-500" 
                 x-transition:leave-start="translate-x-0" 
                 x-transition:leave-end="translate-x-full" 
                 class="pointer-events-auto w-screen max-w-2xl">
                
                <div class="flex h-full flex-col overflow-hidden bg-white shadow-2xl rounded-l-3xl">
                    <!-- Header -->
                    <div class="border-b border-slate-200 bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-3xl font-black">Masuk GriyaGata</h2>
                                <p class="mt-1 text-blue-100">Pilih tipe akun Anda</p>
                            </div>
                            <button @click="openLogin = false" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/20 text-white hover:bg-white/30 transition">
                                <i class="fa-solid fa-xmark text-xl"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 overflow-y-auto">
                        <div class="p-8">
                            <!-- Tab Pilihan Role -->
                            <div x-data="{ activeRole: 'pembeli' }" class="space-y-6">
                                <!-- Tombol Pilihan Role -->
                                <div class="grid grid-cols-3 gap-3">
                                    <button @click="activeRole = 'pembeli'" :class="activeRole === 'pembeli' ? 'border-blue-600 bg-blue-50 shadow-lg' : 'border-slate-200 bg-white'" class="group rounded-2xl border-2 p-5 text-center transition hover:border-blue-400">
                                        <div class="flex justify-center mb-3">
                                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-600 group-hover:bg-blue-200 transition">
                                                <i class="fa-solid fa-user text-lg"></i>
                                            </div>
                                        </div>
                                        <h5 class="font-bold text-slate-900">Pembeli</h5>
                                        <p class="mt-2 text-xs text-slate-600">Cari & simpan rumah impian</p>
                                    </button>

                                    <button @click="activeRole = 'agen'" :class="activeRole === 'agen' ? 'border-emerald-600 bg-emerald-50 shadow-lg' : 'border-slate-200 bg-white'" class="group rounded-2xl border-2 p-5 text-center transition hover:border-emerald-400">
                                        <div class="flex justify-center mb-3">
                                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 group-hover:bg-emerald-200 transition">
                                                <i class="fa-solid fa-briefcase text-lg"></i>
                                            </div>
                                        </div>
                                        <h5 class="font-bold text-slate-900">Agen</h5>
                                        <p class="mt-2 text-xs text-slate-600">Kelola & promosikan properti</p>
                                    </button>

                                    <button @click="activeRole = 'admin'" :class="activeRole === 'admin' ? 'border-purple-600 bg-purple-50 shadow-lg' : 'border-slate-200 bg-white'" class="group rounded-2xl border-2 p-5 text-center transition hover:border-purple-400">
                                        <div class="flex justify-center mb-3">
                                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-purple-100 text-purple-600 group-hover:bg-purple-200 transition">
                                                <i class="fa-solid fa-shield-halved text-lg"></i>
                                            </div>
                                        </div>
                                        <h5 class="font-bold text-slate-900">admin</h5>
                                        <p class="mt-2 text-xs text-slate-600">Kelola sistem & pengguna</p>
                                    </button>
                                </div>

                                <!-- Form Login Pembeli -->
                                <div x-show="activeRole === 'pembeli'" x-transition class="space-y-5">
                                    <div class="rounded-2xl border border-blue-200 bg-blue-50 p-4">
                                        <p class="text-sm font-semibold text-blue-900">
                                            <i class="fa-solid fa-lightbulb mr-2"></i> Sebagai Pembeli, Anda bisa:
                                        </p>
                                        <ul class="mt-3 space-y-2 text-sm text-blue-800">
                                            <li><i class="fa-solid fa-check mr-2 text-blue-600"></i>Simpan rumah favorit ke daftar impian</li>
                                            <li><i class="fa-solid fa-check mr-2 text-blue-600"></i>Tambahkan rumah ke keranjang</li>
                                            <li><i class="fa-solid fa-check mr-2 text-blue-600"></i>Bandingkan harga dan fitur properti</li>
                                        </ul>
                                    </div>

                                    <form action="<?= base_url('auth/login') ?>" method="POST" class="space-y-4">
                                        <input type="hidden" name="role" value="pembeli">
                                        
                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Email atau Nomor HP</label>
                                            <input type="text" name="email" placeholder="nama@email.com atau 08xxxxxxxxxx" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 transition" required>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kata Sandi</label>
                                            <input type="password" name="password" placeholder="••••••••" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 transition" required>
                                        </div>

                                        <div class="flex items-center justify-between">
                                            <label class="flex items-center gap-2 text-sm">
                                                <input type="checkbox" class="rounded border-slate-300 text-blue-600">
                                                <span class="text-slate-700">Ingat saya</span>
                                            </label>
                                            <a href="#" class="text-sm font-semibold text-blue-600 hover:underline">Lupa password?</a>
                                        </div>

                                        <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-3 font-bold text-white hover:bg-blue-700 transition shadow-lg hover:shadow-blue-300/50">
                                            Masuk sebagai Pembeli
                                        </button>
                                    </form>

                                    <div class="relative">
                                        <div class="absolute inset-0 flex items-center">
                                            <div class="w-full border-t border-slate-300"></div>
                                        </div>
                                        <div class="relative flex justify-center text-sm">
                                            <span class="bg-white px-2 text-slate-600">atau</span>
                                        </div>
                                    </div>

                                    <button type="button" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 font-semibold text-slate-700 hover:bg-slate-50 transition flex items-center justify-center gap-2">
                                        <i class="fa-brands fa-google"></i> Masuk dengan Google
                                    </button>

                                    <p class="text-center text-sm text-slate-600">
                                        Belum punya akun? <a href="<?= base_url('register/pembeli') ?>" class="font-bold text-blue-600 hover:underline">Daftar di sini</a>
                                    </p>
                                </div>

                                <!-- Form Login Agen -->
                                <div x-show="activeRole === 'agen'" x-transition class="space-y-5">
                                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                                        <p class="text-sm font-semibold text-emerald-900">
                                            <i class="fa-solid fa-lightbulb mr-2"></i> Sebagai Agen, Anda bisa:
                                        </p>
                                        <ul class="mt-3 space-y-2 text-sm text-emerald-800">
                                            <li><i class="fa-solid fa-check mr-2 text-emerald-600"></i>Kelola katalog properti Anda</li>
                                            <li><i class="fa-solid fa-check mr-2 text-emerald-600"></i>Promosikan rumah ke pembeli</li>
                                            <li><i class="fa-solid fa-check mr-2 text-emerald-600"></i>Lihat analytics & lead pembeli</li>
                                        </ul>
                                    </div>

                                    <form action="<?= base_url('auth/login') ?>" method="POST" class="space-y-4">
                                        <input type="hidden" name="role" value="agen">
                                        
                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Email Agen</label>
                                            <input type="email" name="email" placeholder="agen@email.com" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200 transition" required>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kata Sandi</label>
                                            <input type="password" name="password" placeholder="••••••••" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200 transition" required>
                                        </div>

                                        <div class="flex items-center justify-between">
                                            <label class="flex items-center gap-2 text-sm">
                                                <input type="checkbox" class="rounded border-slate-300 text-emerald-600">
                                                <span class="text-slate-700">Ingat saya</span>
                                            </label>
                                            <a href="#" class="text-sm font-semibold text-emerald-600 hover:underline">Lupa password?</a>
                                        </div>

                                        <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-3 font-bold text-white hover:bg-emerald-700 transition shadow-lg hover:shadow-emerald-300/50">
                                            Masuk sebagai Agen
                                        </button>
                                    </form>

                                    <div class="relative">
                                        <div class="absolute inset-0 flex items-center">
                                            <div class="w-full border-t border-slate-300"></div>
                                        </div>
                                        <div class="relative flex justify-center text-sm">
                                            <span class="bg-white px-2 text-slate-600">atau</span>
                                        </div>
                                    </div>

                                    <p class="text-center text-sm text-slate-600">
                                        Belum terdaftar sebagai Agen? <a href="<?= base_url('register/agen') ?>" class="font-bold text-emerald-600 hover:underline">Daftar Agen</a>
                                    </p>
                                </div>

                                <!-- Form Login Admin -->
                                <div x-show="activeRole === 'admin'" x-transition class="space-y-5">
                                    <div class="rounded-2xl border border-purple-200 bg-purple-50 p-4">
                                        <p class="text-sm font-semibold text-purple-900">
                                            <i class="fa-solid fa-lightbulb mr-2"></i> Dashboard Admin Eksklusif:
                                        </p>
                                        <ul class="mt-3 space-y-2 text-sm text-purple-800">
                                            <li><i class="fa-solid fa-check mr-2 text-purple-600"></i>Pantau semua akun agen & pembeli</li>
                                            <li><i class="fa-solid fa-check mr-2 text-purple-600"></i>Kelola katalog properti platform</li>
                                            <li><i class="fa-solid fa-check mr-2 text-purple-600"></i>Lihat laporan & statistik bisnis</li>
                                        </ul>
                                    </div>

                                    <form action="<?= base_url('auth/login') ?>" method="POST" class="space-y-4">
                                        <input type="hidden" name="role" value="admin">
                                        
                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Email atau Username admin</label>
                                            <input type="text" name="email" placeholder="admin@griyagata.com atau admin_griya" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-200 transition" required>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kata Sandi</label>
                                            <input type="password" name="password" placeholder="••••••••" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-200 transition" required>
                                        </div>

                                        <div class="flex items-center justify-between">
                                            <label class="flex items-center gap-2 text-sm">
                                                <input type="checkbox" class="rounded border-slate-300 text-purple-600">
                                                <span class="text-slate-700">Ingat saya di perangkat ini</span>
                                            </label>
                                        </div>

                                        <button type="submit" class="w-full rounded-xl bg-purple-600 px-4 py-3 font-bold text-white hover:bg-purple-700 transition shadow-lg hover:shadow-purple-300/50">
                                            Masuk ke Admin Dashboard
                                        </button>
                                    </form>

                                    <p class="text-center text-xs text-slate-500 italic">
                                        Akses admin dibatasi hanya untuk tim GriyaGata yang resmi
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
