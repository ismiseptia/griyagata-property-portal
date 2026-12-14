<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<style>
    /* Mencari elemen di sidebar yang mengandung teks menu selain Dashboard dan menyembunyikannya (kecuali Transaksi & Logout) */
    aside a:not([href*="dashboard"]):not([href*="transactions"]):not([href*="logout"]), 
    nav a:not([href*="dashboard"]):not([href*="transactions"]):not([href*="logout"]),
    .sidebar a:not([href*="dashboard"]):not([href*="transactions"]):not([href*="logout"]),
    /* Aturan cadangan jika menu berupa button atau list item */
    sidebar-menu-item:not(:first-child) { 
        display: none !important; 
    }
</style>

<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-slate-800 to-slate-500 dark:from-white dark:to-slate-400">Dashboard</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-1">Ringkasan aktivitas dan performa platform GriyaSaaS.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="<?= base_url('admin/transactions/export') ?>" class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-download"></i> Unduh Laporan
        </a>
        <a href="<?= base_url('admin/transactions/create') ?>" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-xl text-sm font-medium transition-colors shadow-lg shadow-brand-500/30 flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Transaksi Baru
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <!-- Card 1 - Saldo Awal -->
    <div class="glass rounded-2xl p-6 relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-amber-500/10 dark:bg-amber-500/20 rounded-full blur-2xl group-hover:bg-amber-500/20 transition-colors duration-500 pointer-events-none"></div>
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-500 dark:text-slate-400 mb-1">Saldo Awal</p>
                <h3 class="text-2xl font-bold text-slate-800 dark:text-white">Rp <?= number_format($initialCapital ?? 10000000, 0, ',', '.') ?></h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-500/10 flex items-center justify-center text-amber-600 dark:text-amber-400 shadow-sm">
                <i class="fa-solid fa-vault text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-2 text-sm">
            <span class="text-amber-500 flex items-center gap-1 font-medium"><i class="fa-solid fa-circle-info"></i> Kas Awal</span>
            <span class="text-slate-400">Modal Kas Pertama GriyaGata</span>
        </div>
    </div>

    <!-- Card 2 - Saldo Akhir -->
    <div class="glass rounded-2xl p-6 relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-emerald-500/10 dark:bg-emerald-500/20 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-colors duration-500 pointer-events-none"></div>
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-500 dark:text-slate-400 mb-1">Saldo Akhir</p>
                <h3 class="text-2xl font-bold text-slate-800 dark:text-white">Rp <?= number_format($netProfit ?? 0, 0, ',', '.') ?></h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shadow-sm">
                <i class="fa-solid fa-wallet text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-2 text-sm">
            <span class="text-emerald-500 flex items-center gap-1 font-medium"><i class="fa-solid fa-circle-check"></i> Realtime</span>
            <span class="text-slate-400">(Saldo Awal + Pendapatan Premium) - Pengeluaran</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <div class="glass rounded-2xl p-6 flex flex-col">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Aktivitas Terkini</h3>
            <a href="<?= base_url('admin/transactions') ?>" class="text-sm text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300 font-medium">Lihat Semua</a>
        </div>
        
        <div class="flex-1 overflow-y-auto pr-2 space-y-4">
            <?php if (!empty($recentTransactions)): ?>
                <?php foreach ($recentTransactions as $idx => $trx): ?>
                    <?php if($idx >= 5) break; ?>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 <?= $trx['type'] === 'income' ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400' ?>">
                            <i class="fa-solid <?= $trx['type'] === 'income' ? 'fa-arrow-down' : 'fa-arrow-up' ?>"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 truncate"><?= esc($trx['description'] ?? 'Transaksi') ?></p>
                            <p class="text-xs text-slate-500 dark:text-slate-400"><?= date('d M Y', strtotime($trx['transaction_date'])) ?></p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-sm font-bold <?= $trx['type'] === 'income' ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-800 dark:text-white' ?>">
                                <?= $trx['type'] === 'income' ? '+' : '-' ?>Rp <?= number_format($trx['amount'], 0, ',', '.') ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-8 text-slate-500">Belum ada aktivitas.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="glass rounded-2xl p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Pengguna & Status Pembayaran</h3>
        <form action="<?= base_url('admin/dashboard') ?>" method="get" class="relative">
            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="q" value="<?= esc($search ?? '') ?>" placeholder="Cari pengguna..." class="pl-10 pr-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm rounded-xl focus:ring-2 focus:ring-brand-500 focus:outline-none w-full sm:w-64 text-slate-700 dark:text-slate-200 transition-shadow">
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 dark:border-slate-700">
                    <th class="py-4 px-4 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Pengguna</th>
                    <th class="py-4 px-4 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Role</th>
                    <th class="py-4 px-4 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status Pembayaran</th>
                    <th class="py-4 px-4 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jumlah (Rp)</th>
                    <th class="py-4 px-4 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50">
                <?php if(!empty($usersWithPayments)): ?>
                    <?php foreach($usersWithPayments as $user): ?>
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors group">
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['username']) ?>&background=random&color=fff" alt="<?= esc($user['username']) ?>" class="w-10 h-10 rounded-full object-cover">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-200"><?= esc($user['username']) ?></p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400"><?= esc($user['email']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-300">
                                <?= ucfirst($user['role']) ?>
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <?php if ($user['payment_status'] === 'paid' || $user['payment_status'] === 'settlement' || $user['payment_status'] === 'success'): ?>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/30">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Lunas
                                </span>
                            <?php elseif ($user['payment_status'] === 'pending'): ?>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 border border-amber-200 dark:border-amber-800/30">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Tertunda
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Belum Ada
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-4 text-sm text-slate-700 dark:text-slate-300 font-medium">
                            <?= number_format($user['payment_amount'] ?? 0, 0, ',', '.') ?>
                        </td>
                        <td class="py-4 px-4 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="<?= base_url('admin/users/detail/' . $user['id']) ?>" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-brand-600 hover:bg-brand-50 dark:hover:bg-brand-500/10 transition-colors" title="Lihat Detail">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                                <a href="<?= base_url('admin/users/edit/' . $user['id']) ?>" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-500/10 transition-colors" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <a href="<?= base_url('admin/users/delete/' . $user['id']) ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna <?= esc($user['username']) ?>?')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors" title="Hapus">
                                    <i class="fa-regular fa-trash-can"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-500 dark:text-slate-400 text-sm">Belum ada data pengguna.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if (isset($pager)): ?>
        <div class="mt-4 flex justify-center">
            <?= $pager->links('users', 'default_full') ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>