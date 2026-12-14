<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="dashboard-title">
                <i class="fas fa-users"></i> Kelola User
            </h1>
            <p class="text-muted">Total: <strong><?= $totalUsers ?></strong> pengguna</p>
        </div>
        <div class="btn-group" role="group">
            <a href="<?= base_url('/admin/users/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah User
            </a>
            <div class="btn-group dropstart" role="group">
                <button id="exportDropdown" type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-download"></i> Export
                </button>
                <ul class="dropdown-menu" aria-labelledby="exportDropdown">
                    <li>
                        <a class="dropdown-item" href="<?= base_url('/admin/users/export?format=csv' . ($role ? '&role=' . $role : '') . ($status ? '&status=' . $status : '')) ?>">
                            <i class="fas fa-file-csv"></i> Export CSV
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?= base_url('/admin/users/export?format=json' . ($role ? '&role=' . $role : '') . ($status ? '&status=' . $status : '')) ?>">
                            <i class="fas fa-file-code"></i> Export JSON
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search & Filter Card -->
    <div class="dashboard-card mb-4">
        <div class="card-body-custom">
            <form action="<?= base_url('/admin/users') ?>" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">
                        <i class="fas fa-search"></i> Cari User
                    </label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="search" 
                        name="search" 
                        placeholder="Nama, Email, atau Phone..."
                        value="<?= $search ?>"
                    >
                </div>

                <div class="col-md-3">
                    <label for="role" class="form-label">
                        <i class="fas fa-briefcase"></i> Role
                    </label>
                    <select class="form-select" id="role" name="role">
                        <option value="">Semua Role</option>
                        <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="agen" <?= $role === 'agen' ? 'selected' : '' ?>>Agen</option>
                        <option value="owner" <?= $role === 'owner' ? 'selected' : '' ?>>Pemilik</option>
                        <option value="pembeli" <?= $role === 'pembeli' ? 'selected' : '' ?>>Pembeli</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">
                        <i class="fas fa-toggle-on"></i> Status
                    </label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua Status</option>
                        <option value="1" <?= $status === '1' ? 'selected' : '' ?>>Aktif</option>
                        <option value="0" <?= $status === '0' ? 'selected' : '' ?>>Tidak Aktif</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="<?= base_url('/admin/users') ?>" class="btn btn-secondary w-100">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table Card -->
    <div class="dashboard-card">
        <div class="card-header-custom">
            <h5 class="card-title">
                <i class="fas fa-table"></i> Daftar User
            </h5>
            <span class="badge bg-primary"><?= $totalUsers ?> pengguna</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Dibuat Pada</th>
                        <th style="width: 12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php $no = (($page - 1) * $perPage) + 1; ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-sm bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                            <i class="fas fa-user" style="color: #667eea; font-size: 1.2rem;"></i>
                                        </div>
                                        <div>
                                            <strong><?= $user['name'] ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <small><?= $user['email'] ?></small>
                                </td>
                                <td>
                                    <small><?= $user['phone'] ?? '-' ?></small>
                                </td>
                                <td>
                                    <span class="badge role-badge bg-<?= getRoleBadgeColor($user['role']) ?>">
                                        <?= ucfirst($user['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $user['is_active'] ? 'success' : 'danger' ?>">
                                        <?= $user['is_active'] ? 'Aktif' : 'Tidak Aktif' ?>
                                    </span>
                                </td>
                                <td>
                                    <small><?= date('d M Y', strtotime($user['created_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group" style="gap: 4px;">
                                        <a href="<?= base_url('/admin/users/' . $user['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $user['id'] ?>" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>

                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteModal<?= $user['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-sm">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Hapus User</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Apakah Anda yakin ingin menghapus user <strong><?= $user['name'] ?></strong>?</p>
                                                    <p class="text-muted small">Tindakan ini tidak dapat dibatalkan.</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <a href="<?= base_url('/admin/users/' . $user['id'] . '/delete') ?>" class="btn btn-danger">Hapus</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-inbox" style="font-size: 3rem; color: #ddd; margin-bottom: 10px; display: block;"></i>
                                <p class="text-muted">Belum ada user yang sesuai dengan kriteria pencarian</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <nav class="d-flex justify-content-center mt-4 mb-3">
                <ul class="pagination">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= buildPaginationUrl(1, $search, $role, $status) ?>">
                                <i class="fas fa-chevron-left"></i> Pertama
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="<?= buildPaginationUrl($page - 1, $search, $role, $status) ?>">
                                Sebelumnya
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php 
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    
                    for ($i = $startPage; $i <= $endPage; $i++): 
                    ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="<?= buildPaginationUrl($i, $search, $role, $status) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= buildPaginationUrl($page + 1, $search, $role, $status) ?>">
                                Berikutnya
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="<?= buildPaginationUrl($totalPages, $search, $role, $status) ?>">
                                Terakhir <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<style>
    .role-badge {
        font-size: 0.8rem;
        padding: 6px 12px;
    }

    .bg-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }

    .bg-success {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%) !important;
    }

    .bg-danger {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
    }

    .bg-warning {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important;
    }

    .bg-info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
    }

    .btn-group {
        gap: 6px !important;
    }

    .avatar-sm {
        font-weight: bold;
        color: white;
    }

    .pagination {
        margin-bottom: 0;
    }

    .page-link {
        color: #667eea;
        border: 1px solid #ddd;
    }

    .page-link:hover {
        color: #764ba2;
        background-color: #f5f7fa;
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #ddd;
        padding: 10px 12px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn-outline-primary {
        color: #667eea;
        border-color: #667eea;
    }

    .btn-outline-primary:hover {
        background-color: #667eea;
        border-color: #667eea;
    }

    .modal-header {
        border-bottom: 1px solid #e0e0e0;
        background: #f9f9f9;
    }

    .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
</style>

<?= $this->endSection() ?>

<?php 
/**
 * Helper function untuk build pagination URL
 */
function buildPaginationUrl($page, $search = '', $role = '', $status = '') {
    $params = "?page=$page";
    if ($search) $params .= "&search=" . urlencode($search);
    if ($role) $params .= "&role=" . urlencode($role);
    if ($status) $params .= "&status=" . urlencode($status);
    return base_url('/admin/users') . $params;
}

/**
 * Helper function untuk get role badge color
 */
function getRoleBadgeColor($role) {
    $colors = [
        'admin' => 'primary',
        'agen' => 'warning',
        'owner' => 'info',
        'pembeli' => 'success',
    ];
    return $colors[$role] ?? 'secondary';
}
?>
