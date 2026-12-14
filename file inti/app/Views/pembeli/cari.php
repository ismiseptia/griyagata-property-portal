<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Pencarian Lanjutan - GriyaGata'; ?></title>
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
            <h1 class="text-3xl font-bold text-gray-800">Pencarian Lanjutan</h1>
            <p class="text-gray-600 mt-2">Cari properti dengan filter yang lebih detail</p>
        </div>

        <div class="bg-white rounded-2xl p-8 shadow-md">
            <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tipe Properti</label>
                        <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                            <option>-- Pilih --</option>
                            <option>Rumah</option>
                            <option>Apartemen</option>
                            <option>Ruko</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Lokasi</label>
                        <input type="text" placeholder="Surabaya" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                    </div>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition">Cari Properti</button>
            </form>
        </div>
    </div>
</body>
</html>