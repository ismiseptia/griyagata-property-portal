<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-slate-800 to-slate-500 dark:from-white dark:to-slate-400"><?= $title ?? 'Kelola Pengguna' ?></h1>
        <p class="text-slate-500 dark:text-slate-400 mt-1">Kelola data, role, dan pantau status pembayaran pengguna.</p>
    </div>
</div>

<div class="w-full flex flex-col gap-6">
    <!-- Bagian Tabel & Filter (Kanan) -->
    <div class="glass rounded-2xl p-6">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Pengguna</h3>
                <div class="flex gap-2">
                    <?php $queryString = isset($queryParams) ? http_build_query($queryParams) : ''; ?>
                    <a href="<?= base_url('admin/users/export/excel') . ($queryString ? '?' . $queryString : '') ?>" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-600 dark:bg-emerald-500/10 dark:hover:bg-emerald-500/20 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/30 rounded-lg text-sm font-medium transition-colors flex items-center gap-1.5">
                        <i class="fa-solid fa-file-excel"></i> Excel
                    </a>
                    <button id="exportPdf" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 dark:bg-red-500/10 dark:hover:bg-red-500/20 dark:text-red-400 border border-red-200 dark:border-red-800/30 rounded-lg text-sm font-medium transition-colors flex items-center gap-1.5">
                        <i class="fa-solid fa-file-pdf"></i> PDF
                    </button>
                </div>
            </div>

            <!-- Filter Controls -->
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-6">
                <div class="sm:col-span-2 relative">
                    <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" id="searchInput" placeholder="Cari nama, email..." value="<?= esc($search ?? '') ?>" class="w-full pl-10 pr-3 py-2 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 text-slate-700 dark:text-slate-200">
                </div>
                <div>
                    <select id="roleFilter" class="w-full px-3 py-2 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 text-slate-700 dark:text-slate-200">
                        <option value="">Semua Role</option>
                        <option value="admin" <?= isset($roleFilter) && $roleFilter === 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="agen" <?= isset($roleFilter) && $roleFilter === 'agen' ? 'selected' : '' ?>>Agen</option>
                        <option value="pembeli" <?= isset($roleFilter) && $roleFilter === 'pembeli' ? 'selected' : '' ?>>Pembeli</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button id="applyFilters" class="flex-1 bg-brand-50 hover:bg-brand-100 text-brand-600 dark:bg-brand-500/10 dark:hover:bg-brand-500/20 dark:text-brand-400 border border-brand-200 dark:border-brand-800/30 rounded-xl text-sm font-medium transition-colors">
                        Saring
                    </button>
                    <button id="resetFilters" class="w-10 flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-600 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-400 rounded-xl transition-colors">
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="usersTable">
                    <thead>
                        <tr class="border-b border-slate-200/60 dark:border-slate-700/60">
                            <th class="py-3 px-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Pengguna</th>
                            <th class="py-3 px-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Role & Status</th>
                            <th class="py-3 px-3 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100/50 dark:divide-slate-800/50">
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="3" class="py-8 text-center text-slate-500 dark:text-slate-400 text-sm">Belum ada pengguna.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $index => $user): ?>
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors group">
                                    <td class="py-3 px-3">
                                        <div class="flex items-center gap-3">
                                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['username']) ?>&background=random&color=fff" class="w-8 h-8 rounded-full object-cover">
                                            <div>
                                                <p class="text-sm font-bold text-slate-800 dark:text-slate-200 leading-tight"><?= esc($user['username']) ?></p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400"><?= esc($user['email']) ?></p>
                                                <?php if(!empty($user['phone'])): ?>
                                                    <p class="text-[10px] text-slate-400 mt-0.5"><i class="fa-solid fa-phone mr-1"></i><?= esc($user['phone']) ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3">
                                        <div class="flex flex-col items-start gap-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                                <?= esc($user['role']) ?>
                                            </span>
                                            
                                            <?php if (($user['payment_status'] ?? null) === 'paid' || ($user['payment_status'] ?? null) === 'settlement'): ?>
                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium text-emerald-600 dark:text-emerald-400">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Lunas
                                                </span>
                                            <?php elseif (($user['payment_status'] ?? null) === 'pending'): ?>
                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium text-amber-600 dark:text-amber-400">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pending
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium text-slate-400">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-300 dark:bg-slate-600"></span> -
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        <div class="flex items-center justify-end gap-1 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity">
                                            <a href="<?= base_url('admin/users/edit/' . $user['id']) ?>" class="w-7 h-7 rounded text-slate-400 hover:text-brand-600 hover:bg-brand-50 dark:hover:bg-brand-500/10 flex items-center justify-center transition-colors" title="Edit">
                                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                                            </a>
                                            <a href="<?= base_url('admin/users/delete/' . $user['id']) ?>" onclick="return confirm('Hapus pengguna ini?');" class="w-7 h-7 rounded text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 flex items-center justify-center transition-colors" title="Hapus">
                                                <i class="fa-regular fa-trash-can text-xs"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if (isset($pager)): ?>
                <div class="mt-4 flex justify-center">
                    <!-- Pastikan konfigurasi pager pagination CodeIgniter menggunakan template Tailwind atau bisa ditambahkan styling custom via CSS -->
                    <?= $pager->links('users', 'default_full') ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- jsPDF untuk export table -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const applyFilters = document.getElementById('applyFilters');
        const resetFilters = document.getElementById('resetFilters');
        const searchInput = document.getElementById('searchInput');
        const roleFilter = document.getElementById('roleFilter');

        if(applyFilters) {
            applyFilters.addEventListener('click', () => {
                const params = new URLSearchParams();
                if (searchInput.value.trim()) params.set('q', searchInput.value.trim());
                if (roleFilter.value) params.set('role', roleFilter.value);
                // Gunakan URL yang sama jika saat ini di /admin/pembeli atau /admin/agen, fallback ke /admin/users
                const currentPath = window.location.pathname;
                window.location.href = currentPath + '?' + params.toString();
            });
        }

        if(resetFilters) {
            resetFilters.addEventListener('click', () => {
                const currentPath = window.location.pathname.split('?')[0];
                window.location.href = currentPath;
            });
        }

        const exportPdfBtn = document.getElementById('exportPdf');
        if(exportPdfBtn) {
            exportPdfBtn.addEventListener('click', () => {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF({ format: 'a4', unit: 'pt' });
                
                doc.setFontSize(14);
                doc.text('Laporan Pengguna GriyaSaaS', 40, 40);
                doc.setFontSize(10);
                doc.text('Tanggal: ' + new Date().toLocaleDateString('id-ID'), 40, 58);

                // Simple HTML table parsing for PDF
                doc.autoTable({
                    html: '#usersTable',
                    startY: 80,
                    styles: { fontSize: 8, cellPadding: 4 },
                    headStyles: { fillColor: [30, 58, 138], textColor: 255 }, // brand-900 color
                    columns: [
                        { header: 'Pengguna', dataKey: 0 },
                        { header: 'Role & Status', dataKey: 1 },
                        // kolom aksi diabaikan
                    ],
                    columnStyles: {
                        2: { cellWidth: 0, halign: 'center', cellPadding: 0, fontSize: 0, fontStyle: 'hidden' } // sembunyikan kolom aksi
                    }
                });

                doc.save('users_report_' + new Date().getTime() + '.pdf');
            });
        }
    });
</script>
<?= $this->endSection() ?>
