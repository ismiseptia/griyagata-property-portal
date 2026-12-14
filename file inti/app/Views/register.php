<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - GriyaGata</title>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #EEF4FF;
            color: #0F172A;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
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

        @keyframes float-slow {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-15px) scale(1.05); }
        }
        .animate-float {
            animation: float-slow 8s ease-in-out infinite;
        }
    </style>
</head>
<body>
    <!-- Soft decorative glow behind form -->
    <div class="glow-blob w-[450px] h-[450px] top-[-100px] left-[-100px] bg-[#7EA6FF] opacity-30 animate-float"></div>
    <div class="glow-blob w-[350px] h-[350px] bottom-[-50px] right-[-50px] bg-[#4F7DFF] opacity-20"></div>

    <div class="w-full max-w-lg px-4 py-8 relative z-10">
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-[rgba(120,160,255,0.20)]">
            <div class="flex flex-col w-full p-8 sm:p-12 justify-center relative">
                <!-- Back Link -->
                <a href="<?= base_url('/') ?>" class="absolute top-6 right-6 w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-red-50 hover:text-red-500 transition-all active:scale-90" title="Kembali ke Beranda">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </a>

                <div class="mb-8">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="bg-blue-600 p-2 rounded-xl text-white shadow-lg shadow-blue-200">
                            <i class="fa-solid fa-house-chimney text-2xl"></i>
                        </div>
                        <span class="text-3xl font-black text-blue-900 tracking-tighter">GriyaGata</span>
                    </div>
                    <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">Daftar Akun</h2>
                    <p class="text-gray-500 mt-2 font-medium">Lengkapi form berikut untuk mendaftarkan akun baru Anda secara instan.</p>
                </div>

                <!-- Display Errors if Validation Fails -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 flex items-center gap-3 text-xs font-bold shadow-sm mb-6">
                        <i class="fa-solid fa-circle-exclamation text-base text-red-400"></i>
                        <span><?= esc(session()->getFlashdata('error')) ?></span>
                    </div>
                <?php endif; ?>

                <?php 
                $validation = session()->getFlashdata('validation');
                if ($validation && $validation->getErrors()): 
                ?>
                    <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 shadow-sm mb-6 text-xs font-bold space-y-1">
                        <div class="flex items-center gap-2 mb-1 text-sm">
                            <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                            <span>Pendaftaran Gagal:</span>
                        </div>
                        <ul class="list-disc list-inside pl-1 space-y-0.5">
                            <?php foreach ($validation->getErrors() as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('auth/register') ?>" method="POST" class="space-y-5">
                    <?= csrf_field() ?>
                    
                    <!-- Username Field -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700 ml-1">Username</label>
                        <div class="relative group">
                            <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-blue-600 transition"></i>
                            <input type="text" name="username" placeholder="Masukkan username Anda" value="<?= old('username') ?>" class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium" required>
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700 ml-1">Email</label>
                        <div class="relative group">
                            <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-blue-600 transition"></i>
                            <input type="email" name="email" placeholder="nama@email.com" value="<?= old('email') ?>" class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium" required>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700 ml-1">Password</label>
                        <div class="relative group">
                            <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-blue-600 transition"></i>
                            <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 outline-none transition-all font-medium" required>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-blue-900 text-white py-4 rounded-2xl font-bold text-lg hover:bg-blue-800 hover:shadow-xl hover:shadow-blue-200 transition-all active:scale-[0.98] mt-2">
                        Daftar Sekarang
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-gray-500 text-sm font-medium">Sudah punya akun? <a href="<?= base_url('/?login=1') ?>" class="text-blue-600 font-bold hover:underline">Masuk di sini</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
