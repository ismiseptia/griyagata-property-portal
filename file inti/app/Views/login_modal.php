<!-- Creative Login Slide-Over GriyaGata -->
<div x-show="openLogin" 
     class="fixed inset-0 z-[100] overflow-hidden" 
     x-cloak>
    
    <div class="absolute inset-0 overflow-hidden">
        <!-- Backdrop Blur (Latar belakang yang menjadi buram saat menu muncul) -->
        <div x-show="openLogin" 
             x-transition:enter="ease-in-out duration-500" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in-out duration-500" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             @click="openLogin = false"
             class="absolute inset-0 bg-blue-900/40 backdrop-blur-md transition-opacity">
        </div>

        <div class="pointer-events-none fixed inset-0 flex items-center justify-center p-4 z-[100]">
            <!-- Panel Utama Centered -->
            <div x-show="openLogin" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 scale-95" 
                 x-transition:enter-end="opacity-100 scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 scale-100" 
                 x-transition:leave-end="opacity-0 scale-95" 
                 class="pointer-events-auto w-full max-w-lg bg-white shadow-2xl rounded-3xl overflow-hidden relative">
                
                <!-- Form Login Modern -->
                <div class="flex flex-col w-full p-8 sm:p-12 justify-center relative">
                    <!-- Tombol Close -->
                    <button @click="openLogin = false" class="absolute top-6 right-6 w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-red-50 hover:text-red-500 transition-all active:scale-90">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>

                    <div class="mb-10">
                        <div class="flex items-center gap-2 mb-6">
                            <div class="bg-blue-600 p-2 rounded-xl text-white shadow-lg shadow-blue-200">
                                <i class="fa-solid fa-house-chimney text-2xl"></i>
                            </div>
                            <span class="text-3xl font-black text-blue-900 tracking-tighter">GriyaGata</span>
                        </div>
                        <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">Selamat Datang!</h2>
                        <p class="text-gray-500 mt-2 font-medium">Silakan masuk ke akun Anda untuk pengalaman mencari properti yang lebih baik.</p>
                    </div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 flex items-center gap-3 text-xs font-bold shadow-sm mb-6">
                            <i class="fa-solid fa-circle-exclamation text-base text-red-400"></i>
                            <span><?= esc(session()->getFlashdata('error')) ?></span>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('auth/login') ?>" method="POST" class="space-y-6">
                        <?= csrf_field() ?>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 ml-1">Email atau Username</label>
                            <div class="relative group">
                                <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-blue-600 transition"></i>
                                <input type="text" name="email" placeholder="nama@email.com atau username" class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium" required>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700 ml-1">Password</label>
                            <div class="relative group">
                                <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-blue-600 transition"></i>
                                <input type="password" name="password" placeholder="••••••••" class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium" required>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <label class="flex items-center gap-2 text-sm text-gray-600">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span>Ingat saya</span>
                            </label>
                            <a href="#" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Lupa Password?</a>
                        </div>

                        <button type="submit" class="w-full bg-blue-900 text-white py-4 rounded-2xl font-bold text-lg hover:bg-blue-800 hover:shadow-xl hover:shadow-blue-200 transition-all active:scale-[0.98]">
                            Masuk Sekarang
                        </button>
                    </form>

                    <div class="mt-12 text-center">
                        <p class="text-gray-500 text-sm font-medium">Belum punya akun? <a href="<?= base_url('auth/register') ?>" class="text-blue-600 font-bold hover:underline">Daftar Akun Baru</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    
    @keyframes pulse-slow {
        0%, 100% { opacity: 1; transform: translateY(0); }
        50% { opacity: 0.95; transform: translateY(-10px); }
    }
    .animate-pulse-slow {
        animation: pulse-slow 8s ease-in-out infinite;
    }
</style>