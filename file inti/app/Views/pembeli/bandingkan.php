<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Bandingkan - GriyaGata'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-rumah123 { background-color: #1a438d; }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-rumah123 text-white sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <a href="<?= base_url('/') ?>" class="flex items-center gap-2 group cursor-pointer hover:opacity-80 transition">
                    <div class="bg-white/20 p-2 rounded-lg group-hover:bg-white/40 transition-all">
                        <i class="fa-solid fa-house-chimney text-2xl"></i>
                    </div>
                    <span class="text-2xl font-extrabold tracking-tighter">GriyaGata</span>
                </a>
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-3">
                        <span class="text-lg font-medium"><?= session()->get('username') ?></span>
                        <a href="<?= base_url('auth/logout') ?>" class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-lg text-xs font-bold transition-all">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Bandingkan Properti</h1>
            <p class="text-gray-600 mt-2">Bandingkan properti untuk membuat keputusan yang lebih baik</p>
        </div>

        <div class="bg-white rounded-2xl p-8 shadow-md text-center">
            <i class="fa-solid fa-chart-bar text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-600">Belum ada properti untuk dibandingkan. <a href="<?= base_url('/') ?>" class="text-blue-600 font-bold hover:underline">Mulai cari properti</a></p>
        </div>
    </div>
</body>
</html>