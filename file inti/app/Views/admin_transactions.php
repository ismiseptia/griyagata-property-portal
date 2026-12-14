<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-slate-800 to-slate-500 dark:from-white dark:to-slate-400">Kelola Transaksi</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-1">Daftar riwayat transaksi pendapatan dan pengeluaran sistem.</p>
    </div>
    <div>
        <a href="<?= base_url('admin/transactions/create') ?>" class="px-4 py-2.5 bg-brand-600 hover:bg-brand-700 text-white rounded-xl text-sm font-medium transition-all shadow-lg shadow-brand-500/30 flex items-center gap-2 group">
            <i class="fa-solid fa-plus group-hover:rotate-90 transition-transform"></i> Transaksi Baru
        </a>
    </div>
</div>

<div class="glass rounded-2xl p-6 relative overflow-hidden">
    <!-- Dekorasi blur di background -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-brand-500/5 dark:bg-brand-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 relative z-10">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Transaksi</h3>
        <form action="<?= base_url('admin/transactions') ?>" method="get" class="relative">
            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="q" value="<?= esc($search ?? '') ?>" placeholder="Cari deskripsi atau pengguna..." class="pl-10 pr-4 py-2 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700/50 text-sm rounded-xl focus:ring-2 focus:ring-brand-500 focus:outline-none w-full sm:w-64 text-slate-700 dark:text-slate-200 transition-shadow">
        </form>
    </div>

    <div class="overflow-x-auto relative z-10">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200/60 dark:border-slate-700/60">
                    <th class="py-4 px-4 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">ID Transaksi</th>
                    <th class="py-4 px-4 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama Pembeli</th>
                    <th class="py-4 px-4 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tipe/Kategori</th>
                    <th class="py-4 px-4 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nominal (Amount)</th>
                    <th class="py-4 px-4 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tanggal Transaksi</th>
                    <th class="py-4 px-4 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status Pembayaran</th>
                    <th class="py-4 px-4 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100/50 dark:divide-slate-800/50">
                <?php if(!empty($transactions)): ?>
                    <?php foreach ($transactions as $transaction): ?>
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors group">
                        <td class="py-4 px-4 text-sm font-medium text-slate-600 dark:text-slate-400">
                            #<?= $transaction['id'] ?>
                        </td>
                        <td class="py-4 px-4 text-sm text-slate-700 dark:text-slate-300">
                            <?= !empty($transaction['user_name']) ? esc($transaction['user_name']) : '<span class="text-slate-400 italic">Umum</span>' ?>
                        </td>
                        <td class="py-4 px-4 text-sm text-slate-700 dark:text-slate-300">
                            <?php if ($transaction['source_table'] === 'payment'): ?>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200/50">
                                    Pemasukan (Premium)
                                </span>
                            <?php else: ?>
                                <?php if ($transaction['status'] === 'income'): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200/50">
                                        Pemasukan (Manual)
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400 border border-red-200/50">
                                        Pengeluaran
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-4 text-sm font-bold <?= ($transaction['source_table'] === 'payment' || $transaction['status'] === 'income') ? 'text-emerald-650 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' ?>">
                            <?= ($transaction['source_table'] === 'payment' || $transaction['status'] === 'income') ? '+' : '-' ?>Rp <?= number_format($transaction['amount'], 0, ',', '.') ?>
                        </td>
                        <td class="py-4 px-4 text-sm text-slate-700 dark:text-slate-300">
                            <i class="fa-regular fa-calendar text-slate-400 mr-1.5"></i>
                            <?= date('d M Y H:i', strtotime($transaction['created_at'])) ?>
                        </td>
                        <td class="py-4 px-4">
                            <?php if ($transaction['source_table'] === 'payment'): ?>
                                <?php if ($transaction['status'] === 'success' || $transaction['status'] === 'settlement' || $transaction['status'] === 'paid'): ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 border border-emerald-200/30">
                                        Sukses
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300 border border-amber-200/30">
                                        <?= ucfirst($transaction['status'] ?? 'Pending') ?>
                                    </span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-300 border border-slate-200/30">
                                    Selesai
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 px-4 text-right">
                            <?php if ($transaction['source_table'] === 'transaction' && $transaction['status'] === 'expense'): ?>
                                <div class="flex items-center justify-end gap-2 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                                    <a href="<?= base_url('admin/pengeluaran/edit/' . $transaction['id']) ?>" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-brand-600 hover:bg-brand-50 dark:hover:bg-brand-500/10 transition-colors" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="<?= base_url('admin/pengeluaran/delete/' . $transaction['id']) ?>" onclick="return confirm('Yakin ingin menghapus transaksi ini?')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors" title="Hapus">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>
                                </div>
                            <?php else: ?>
                                <span class="text-slate-400 font-bold select-none">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-500 dark:text-slate-400 text-sm">Belum ada data transaksi keuangan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if (isset($pager)): ?>
        <div class="mt-4 flex justify-center relative z-10">
            <?= $pager->links('transactions', 'default_full') ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>