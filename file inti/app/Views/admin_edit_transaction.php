<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="mb-8">
    <div class="flex items-center gap-3 text-sm text-slate-500 dark:text-slate-400 mb-2">
        <a href="<?= base_url('admin/transactions') ?>" class="hover:text-brand-600 transition-colors">Transaksi</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-slate-800 dark:text-slate-200 font-medium">Edit Transaksi</span>
    </div>
    <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-slate-800 to-slate-500 dark:from-white dark:to-slate-400">Edit Data Transaksi</h1>
    <p class="text-slate-500 dark:text-slate-400 mt-1">Perbarui rincian transaksi #<?= $transaction['id'] ?>.</p>
</div>

<div class="max-w-3xl">
    <div class="glass rounded-2xl p-6 md:p-8 relative overflow-hidden">
        <form action="<?= base_url('admin/transactions/update/' . $transaction['id']) ?>" method="post" class="space-y-6 relative z-10">
            <?= csrf_field() ?>
            <!-- Asumsikan rute edit menggunakan parameter atau update. Menyesuaikan rute bawaan sebelumnya yang action="/admin/edit-transaction/ID" -->
            <!-- Kita pastikan sesuai dengan Controller updateTransaction() -->
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Tipe -->
                <div>
                    <label for="type" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Tipe Transaksi</label>
                    <div class="relative">
                        <select id="type" name="type" required class="w-full appearance-none bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-shadow">
                            <option value="income" <?= $transaction['type'] == 'income' ? 'selected' : '' ?>>Pendapatan</option>
                            <option value="expense" <?= $transaction['type'] == 'expense' ? 'selected' : '' ?>>Pengeluaran</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Jumlah -->
                <div>
                    <label for="amount" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Jumlah (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 dark:text-slate-400 font-medium">Rp</span>
                        <input type="number" step="1" id="amount" name="amount" value="<?= (int)$transaction['amount'] ?>" required class="w-full bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 rounded-xl pl-12 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-shadow">
                    </div>
                </div>
            </div>

            <!-- Tanggal -->
            <div>
                <label for="transaction_date" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Tanggal Transaksi</label>
                <div class="relative">
                    <input type="date" id="transaction_date" name="transaction_date" value="<?= date('Y-m-d', strtotime($transaction['transaction_date'] ?? $transaction['created_at'])) ?>" required class="w-full bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-shadow">
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Deskripsi Keterangan</label>
                <textarea id="description" name="description" rows="3" required class="w-full bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-shadow resize-none"><?= esc($transaction['description']) ?></textarea>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-slate-200/50 dark:border-slate-700/50">
                <button type="submit" class="px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white rounded-xl font-medium transition-all shadow-lg shadow-brand-500/30 flex items-center gap-2">
                    <i class="fa-solid fa-check"></i> Perbarui Data
                </button>
                <a href="<?= base_url('admin/transactions') ?>" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-xl font-medium transition-colors">
                    Batalkan
                </a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>