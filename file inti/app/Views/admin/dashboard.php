<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="dashboard-title">
                <i class="fas fa-home"></i> Dashboard GriyaGata
            </h1>
            <p class="text-muted">Selamat datang kembali, <?= session()->get('user_name') ?? 'Admin' ?>!</p>
        </div>
    </div>

    <!-- Statistics Cards Row 1 -->
    <div class="row mb-4">
        <!-- Total Users Card -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Total User</p>
                    <h3 class="stat-value"><?= $totalUsers ?? 0 ?></h3>
                    <p class="stat-change">
                        <i class="fas fa-arrow-up"></i> +<?= $todayUsers ?? 0 ?> hari ini
                    </p>
                </div>
            </div>
        </div>

        <!-- Total Income Card -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-card-success">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Total Pendapatan</p>
                    <h3 class="stat-value">Rp <?= number_format($totalIncome ?? 0, 0, ',', '.') ?></h3>
                    <p class="stat-change">
                        <i class="fas fa-arrow-up"></i> Bulan ini
                    </p>
                </div>
            </div>
        </div>

        <!-- Total Expense Card -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-card-danger">
                <div class="stat-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Total Pengeluaran</p>
                    <h3 class="stat-value">Rp <?= number_format($totalExpense ?? 0, 0, ',', '.') ?></h3>
                    <p class="stat-change">
                        <i class="fas fa-arrow-down"></i> Bulan ini
                    </p>
                </div>
            </div>
        </div>

        <!-- Net Profit Card -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-card-info">
                <div class="stat-icon">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Keuntungan Bersih</p>
                    <h3 class="stat-value">Rp <?= number_format($netProfit ?? 0, 0, ',', '.') ?></h3>
                    <p class="stat-change <?= ($netProfit ?? 0) >= 0 ? 'positive' : 'negative' ?>">
                        <i class="fas fa-arrow-<?= ($netProfit ?? 0) >= 0 ? 'up' : 'down' ?>"></i> 
                        <?= abs($netProfit ?? 0) > 0 ? 'Profitable' : 'Loss' ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards Row 2 - User Breakdown -->
    <div class="row mb-4">
        <!-- Admin Count -->
        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="mini-stat-card">
                <div class="mini-stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="mini-stat-content">
                    <p class="mini-stat-label">Admin</p>
                    <h4 class="mini-stat-value"><?= $totalAdmins ?? 0 ?></h4>
                </div>
            </div>
        </div>

        <!-- Agent Count -->
        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="mini-stat-card">
                <div class="mini-stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <i class="fas fa-handshake"></i>
                </div>
                <div class="mini-stat-content">
                    <p class="mini-stat-label">Agen</p>
                    <h4 class="mini-stat-value"><?= $totalAgents ?? 0 ?></h4>
                </div>
            </div>
        </div>

        <!-- Owner Count -->
        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="mini-stat-card">
                <div class="mini-stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <i class="fas fa-building"></i>
                </div>
                <div class="mini-stat-content">
                    <p class="mini-stat-label">Pemilik</p>
                    <h4 class="mini-stat-value"><?= $totalOwners ?? 0 ?></h4>
                </div>
            </div>
        </div>

        <!-- Buyer Count -->
        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
            <div class="mini-stat-card">
                <div class="mini-stat-icon" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="mini-stat-content">
                    <p class="mini-stat-label">Pembeli</p>
                    <h4 class="mini-stat-value"><?= $totalBuyers ?? 0 ?></h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Kelola Metrik (menggantikan grafik) -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header-custom">
                    <h5 class="card-title">
                        <i class="fas fa-sliders-h"></i> Kelola Metrik
                    </h5>
                    <button id="addMetricBtn" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Tambah Metrik Baru
                    </button>
                </div>
                <div class="card-body-custom">
                    <p class="text-muted mb-3">Daftar metrik yang dapat diubah atau dihapus. Fokus pada operasi CRUD — tidak ada grafik.</p>

                    <div class="list-group">
                        <?php if (!empty($metrics) && is_array($metrics)): ?>
                            <?php foreach ($metrics as $m): ?>
                                <div class="d-flex align-items-center justify-content-between list-group-item mb-2">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width:44px;height:44px;">
                                            <i class="fas fa-chart-bar text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= esc($m['name'] ?? 'Metrik') ?></div>
                                            <div class="text-muted small"><?= esc($m['description'] ?? '') ?></div>
                                        </div>
                                    </div>
                                    <div class="btn-group">
                                        <a href="<?= base_url('admin/metrics/edit/'.($m['id'] ?? '')) ?>" class="btn btn-sm btn-outline-secondary" title="Ubah">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <form action="<?= base_url('admin/metrics/delete/'.($m['id'] ?? '')) ?>" method="post" class="d-inline-block" onsubmit="return confirmDelete();">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">Belum ada metrik. Silakan tambahkan metrik baru.</div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header-custom">
                    <h5 class="card-title">
                        <i class="fas fa-exchange-alt"></i> Transaksi Terbaru
                    </h5>
                    <a href="<?= base_url('/admin/transactions') ?>" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Tipe</th>
                                <th>Deskripsi</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recentTransactions)): ?>
                                <?php foreach ($recentTransactions as $index => $transaction): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <span class="badge bg-<?= $transaction['type'] === 'income' ? 'success' : 'danger' ?>">
                                                <?= ucfirst($transaction['type']) ?>
                                            </span>
                                        </td>
                                        <td><?= $transaction['description'] ?? '-' ?></td>
                                        <td class="fw-bold">Rp <?= number_format($transaction['amount'] ?? 0, 0, ',', '.') ?></td>
                                        <td><?= date('d M Y H:i', strtotime($transaction['created_at'] ?? date('Y-m-d'))) ?></td>
                                        <td>
                                            <span class="badge bg-success">Completed</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox"></i> Belum ada transaksi
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .dashboard-title {
        color: #2c3e50;
        font-weight: bold;
        margin-bottom: 10px;
    }

    /* Stat Cards */
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border-top: 4px solid;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .stat-card-primary {
        border-top-color: #667eea;
    }

    .stat-card-success {
        border-top-color: #28a745;
    }

    .stat-card-danger {
        border-top-color: #dc3545;
    }

    .stat-card-info {
        border-top-color: #17a2b8;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: white;
    }

    .stat-card-primary .stat-icon {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .stat-card-success .stat-icon {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }

    .stat-card-danger .stat-icon {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .stat-card-info .stat-icon {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .stat-content {
        flex: 1;
    }

    .stat-label {
        color: #999;
        font-size: 0.9rem;
        margin-bottom: 5px;
        font-weight: 500;
    }

    .stat-value {
        color: #2c3e50;
        font-size: 1.8rem;
        font-weight: bold;
        margin: 0;
    }

    .stat-change {
        color: #28a745;
        font-size: 0.85rem;
        margin: 8px 0 0 0;
    }

    .stat-change.negative {
        color: #dc3545;
    }

    .stat-change.positive {
        color: #28a745;
    }

    /* Mini Stat Cards */
    .mini-stat-card {
        background: white;
        border-radius: 10px;
        padding: 15px;
        display: flex;
        gap: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .mini-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    .mini-stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
    }

    .mini-stat-label {
        color: #999;
        font-size: 0.8rem;
        margin-bottom: 3px;
        font-weight: 500;
    }

    .mini-stat-value {
        color: #2c3e50;
        font-size: 1.3rem;
        font-weight: bold;
        margin: 0;
    }

    /* Dashboard Cards */
    .dashboard-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .dashboard-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .card-header-custom {
        padding: 20px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-title {
        color: #2c3e50;
        font-weight: bold;
        margin: 0;
    }

    .card-body-custom {
        padding: 20px;
    }

    .table {
        color: #333;
    }

    .table thead th {
        color: #666;
        font-weight: 600;
        border-bottom: 2px solid #f0f0f0;
    }

    .table tbody tr {
        border-bottom: 1px solid #f0f0f0;
        transition: background-color 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #f9f9f9;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stat-card {
            flex-direction: column;
            text-align: center;
        }

        .stat-icon {
            margin: 0 auto;
        }

        .card-header-custom {
            flex-direction: column;
            gap: 10px;
            align-items: flex-start;
        }
    }
</style>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>
    // Konfirmasi penghapusan sederhana untuk CRUD metrik
    function confirmDelete() {
        return confirm('Yakin ingin menghapus metrik ini? Aksi ini tidak dapat dibatalkan.');
    }

    // Tombol tambah metrik — arahkan ke halaman pembuatan metrik jika ada
    document.addEventListener('DOMContentLoaded', function() {
        const addBtn = document.getElementById('addMetricBtn');
        if (addBtn) {
            addBtn.addEventListener('click', function() {
                window.location.href = '<?= base_url('admin/metrics/create') ?>';
            });
        }
    });
</script>

<?= $this->endSection() ?>
