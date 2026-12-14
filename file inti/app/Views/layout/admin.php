<!DOCTYPE html>
<html lang="id" class="dark:bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Dashboard | GriyaGata' ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* Glassmorphism utilities */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .dark .glass {
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        /* Smooth scrolling and transitions */
        html { scroll-behavior: smooth; }
        .transition-all { transition-property: all; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 300ms; }
        
        [x-cloak] { display: none !important; }
        
        /* Custom scrollbar for sidebar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .dark ::-webkit-scrollbar-thumb { background: #475569; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 dark:bg-slate-900 dark:text-slate-200 antialiased font-sans transition-colors duration-300" x-data="{ sidebarOpen: false, darkMode: false }" :class="{ 'dark': darkMode }">

    <div class="flex h-screen overflow-hidden relative">
        
        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-20 bg-slate-900/50 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-64 glass shadow-2xl transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-auto flex flex-col h-full border-r border-slate-200 dark:border-slate-800">
            <div class="flex items-center justify-center h-20 border-b border-slate-200/50 dark:border-slate-700/50">
                <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-brand-500/30 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-bolt text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-slate-800 to-slate-600 dark:from-white dark:to-slate-300 tracking-tight">GriyaSaaS</span>
                </a>
            </div>

            <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1.5">
                <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Menu Utama</p>
                
                <?php 
                $uri = service('uri');
                $segment = $uri->getSegment(2) ?? '';
                $isDashboard = ($segment === 'dashboard' || $segment === '');
                $isTransactions = (strpos($segment, 'transaction') !== false);
                ?>
                
                <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl <?= $isDashboard ? 'text-brand-600 bg-brand-50/80 dark:bg-brand-500/10 dark:text-brand-400 font-medium' : 'text-slate-600 hover:bg-slate-50 dark:text-slate-400 dark:hover:bg-slate-800/50' ?> transition-all">
                    <i class="fa-solid fa-house w-5 text-center"></i>
                    Dashboard
                </a>

                <a href="<?= base_url('admin/transactions') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl <?= $isTransactions ? 'text-brand-600 bg-brand-50/80 dark:bg-brand-500/10 dark:text-brand-400 font-medium' : 'text-slate-600 hover:bg-slate-50 dark:text-slate-400 dark:hover:bg-slate-800/50' ?> transition-all">
                    <i class="fa-solid fa-exchange-alt w-5 text-center"></i>
                    Kelola Transaksi
                </a>
            </nav>

            <div class="p-4 border-t border-slate-200/50 dark:border-slate-700/50">
                <a href="<?= base_url('auth/logout') ?>" class="flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-xl text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 font-medium transition-all group">
                    <i class="fa-solid fa-arrow-right-from-bracket group-hover:-translate-x-1 transition-transform"></i>
                    Keluar
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden bg-slate-50/50 dark:bg-slate-900/50 relative">
            
            <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 bg-brand-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-20 dark:opacity-10 pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-indigo-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-20 dark:opacity-10 pointer-events-none"></div>

            <header class="h-20 glass border-b border-slate-200/50 dark:border-slate-700/50 flex items-center justify-between px-6 z-10 sticky top-0">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 focus:outline-none">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>

                <div class="hidden sm:flex items-center gap-2 text-sm font-medium text-slate-500 dark:text-slate-400">
                    <i class="fa-solid fa-house"></i>
                    <span>/</span>
                    <span class="text-slate-800 dark:text-slate-200"><?= $title ?? 'Overview' ?></span>
                </div>

                <div class="flex items-center gap-4 ml-auto">
                    <button @click="darkMode = !darkMode" class="w-10 h-10 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800 transition-colors">
                        <i class="fa-solid" :class="darkMode ? 'fa-sun' : 'fa-moon'"></i>
                    </button>

                    <button class="relative w-10 h-10 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800 transition-colors">
                        <i class="fa-regular fa-bell text-lg"></i>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white dark:ring-slate-900"></span>
                    </button>

                    <div class="relative" x-data="{ profileOpen: false }">
                        <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false" class="flex items-center gap-3 focus:outline-none pl-2">
                            <div class="text-right hidden md:block">
                                <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 leading-tight"><?= session()->get('username') ?? 'Admin' ?></p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Administrator</p>
                            </div>
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode(session()->get('username') ?? 'Admin') ?>&background=random&color=fff" alt="Admin Profile" class="w-10 h-10 rounded-full ring-2 ring-white dark:ring-slate-800 shadow-sm object-cover">
                        </button>
                        
                        <div x-show="profileOpen" x-transition.opacity.duration.200ms class="absolute right-0 mt-3 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700 py-1 z-50" x-cloak>
                            <a href="<?= base_url('/') ?>" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50"><i class="fa-solid fa-globe w-5"></i> Lihat Website</a>
                            <div class="border-t border-slate-100 dark:border-slate-700 my-1"></div>
                            <a href="<?= base_url('auth/logout') ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10"><i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 md:p-8 z-10">
                
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50/80 dark:bg-green-900/20 dark:border-green-800 p-4 text-green-700 dark:text-green-400 flex items-center gap-3 shadow-sm" x-data="{ show: true }" x-show="show">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                        <span class="flex-1 text-sm font-medium"><?= session()->getFlashdata('success') ?></span>
                        <button @click="show = false" class="text-green-500 hover:text-green-700"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50/80 dark:bg-red-900/20 dark:border-red-800 p-4 text-red-700 dark:text-red-400 flex items-center gap-3 shadow-sm" x-data="{ show: true }" x-show="show">
                        <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                        <span class="flex-1 text-sm font-medium"><?= session()->getFlashdata('error') ?></span>
                        <button @click="show = false" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
                
            </main>
        </div>
    </div>

    <?= $this->renderSection('scripts') ?>
</body>
</html>