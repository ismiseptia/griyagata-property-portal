<!-- Modern Premium Navbar -->
<nav class="sticky top-0 z-50 bg-[#EEF4FF]/80 backdrop-blur-xl border-b border-[rgba(120,160,255,0.20)] shadow-lg shadow-[#123DFF]/5 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Brand Logo -->
            <a href="<?= base_url('/') ?>" class="flex items-center gap-3 group">
                <div class="p-2.5 rounded-xl shadow-lg group-hover:scale-105 transition-all duration-300"
                     style="background: linear-gradient(135deg, #123DFF, #4F7DFF); box-shadow: 0 4px 14px rgba(18,61,255,0.25);">
                    <i class="fa-solid fa-house-chimney text-xl text-white"></i>
                </div>
                <span class="text-2xl font-black text-[#0F172A] tracking-tight transition-colors duration-300 group-hover:text-[#123DFF]">GriyaGata</span>
            </a>
            
            <!-- Desktop Links & Account -->
            <div class="hidden md:flex items-center gap-4">
                <!-- Account Button / Status -->
                <?php if (session()->get('logged_in')): ?>
                    <div class="flex items-center gap-3">
                        <div class="flex flex-col text-right">
                            <span class="text-sm font-bold text-[#0F172A]"><?= esc(session()->get('nama_lengkap') ?? session()->get('username')) ?></span>
                            <span class="text-[10px] font-semibold text-amber-600 uppercase tracking-wider flex items-center justify-end gap-1">
                                <?php if (session()->get('is_premium')): ?>
                                    <span class="text-amber-500">💎 Premium</span>
                                <?php else: ?>
                                    <span class="text-slate-400">Regular</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <!-- Logout Button -->
                        <a href="<?= base_url('auth/logout') ?>" class="inline-flex items-center justify-center p-2.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl transition-all duration-300 active:scale-95" title="Keluar">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <button @click="openLogin = true" class="inline-flex items-center gap-2 px-6 py-2.5 text-white font-bold text-sm rounded-full transition-all duration-300 active:scale-95" style="background: linear-gradient(135deg, #123DFF, #4F7DFF); box-shadow: 0 4px 14px rgba(18,61,255,0.25);">
                        <i class="fa-regular fa-user text-xs"></i> Masuk
                    </button>
                <?php endif; ?>
            </div>

            <!-- Mobile Menu Toggle -->
            <div class="flex md:hidden items-center gap-3">
                <!-- User Account Profile Button on Mobile -->
                <?php if (session()->get('logged_in')): ?>
                    <span class="text-xs font-bold text-[#0F172A] bg-[#EEF4FF] px-3 py-1.5 rounded-full border border-[rgba(120,160,255,0.15)]">
                        <?= esc(session()->get('username')) ?>
                    </span>
                <?php endif; ?>

                <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2.5 bg-[#EEF4FF]/80 hover:bg-[#EEF4FF] border border-[rgba(120,160,255,0.15)] rounded-xl text-[#0F172A] transition-all">
                    <i :class="mobileMenuOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars'" class="text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="md:hidden border-t border-[rgba(120,160,255,0.20)] bg-[#EEF4FF]/95 backdrop-blur-xl" 
         x-cloak>
        <div class="px-4 pt-3 pb-6 space-y-3">



            
            <div class="border-t border-[rgba(120,160,255,0.20)] pt-3">
                <?php if (session()->get('logged_in')): ?>
                    <div class="px-4 py-3 flex items-center justify-between bg-[#123DFF]/5 rounded-xl border border-[rgba(120,160,255,0.15)]">
                        <div>
                            <div class="font-bold text-[#0F172A] text-sm"><?= esc(session()->get('nama_lengkap') ?? session()->get('username')) ?></div>
                            <div class="text-xs text-amber-600 font-semibold mt-0.5">
                                <?= session()->get('is_premium') ? '💎 Premium Account' : 'Regular Account' ?>
                            </div>
                        </div>
                        <a href="<?= base_url('auth/logout') ?>" class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-600 text-xs font-bold rounded-lg transition">Logout</a>
                    </div>
                <?php else: ?>
                    <button @click="openLogin = true; mobileMenuOpen = false" class="w-full text-center px-4 py-3.5 text-white font-bold rounded-xl transition shadow-lg shadow-[#123DFF]/15" style="background: linear-gradient(135deg, #123DFF, #4F7DFF);">
                        Masuk ke Akun
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
