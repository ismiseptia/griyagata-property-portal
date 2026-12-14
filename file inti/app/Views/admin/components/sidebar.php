<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <h5>GriyaGata</h5>
        <small>Admin Panel</small>
    </div>

    <ul class="sidebar-menu">
        <!-- Dashboard -->
        <li>
            <a href="<?= base_url('/admin') ?>" class="<?= (strpos(current_url(), '/admin') === 0 && strpos(current_url(), '/admin/') === false) ? 'active' : '' ?>">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- Users Management -->
        <li>
            <a href="<?= base_url('/admin/users') ?>" class="<?= strpos(current_url(), '/admin/users') !== false ? 'active' : '' ?>">
                <i class="fas fa-users"></i>
                <span>Kelola User</span>
            </a>
        </li>

        <!-- Transactions -->
        <li>
            <a href="<?= base_url('/admin/transactions') ?>" class="<?= strpos(current_url(), '/admin/transactions') !== false ? 'active' : '' ?>">
                <i class="fas fa-exchange-alt"></i>
                <span>Transaksi</span>
            </a>
        </li>

        <!-- Properties -->
        <li>
            <a href="<?= base_url('/admin/properties') ?>" class="<?= strpos(current_url(), '/admin/properties') !== false ? 'active' : '' ?>">
                <i class="fas fa-home"></i>
                <span>Properti</span>
            </a>
        </li>

        <!-- Reports -->
        <li>
            <a href="<?= base_url('/admin/reports') ?>" class="<?= strpos(current_url(), '/admin/reports') !== false ? 'active' : '' ?>">
                <i class="fas fa-file-alt"></i>
                <span>Laporan</span>
            </a>
        </li>

        <!-- Divider -->
        <li style="border-top: 1px solid rgba(255, 255, 255, 0.1); margin: 20px 0; padding: 0;"></li>

        <!-- Settings -->
        <li>
            <a href="<?= base_url('/admin/settings') ?>" class="<?= strpos(current_url(), '/admin/settings') !== false ? 'active' : '' ?>">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>
        </li>

        <!-- Help -->
        <li>
            <a href="<?= base_url('/admin/help') ?>" class="<?= strpos(current_url(), '/admin/help') !== false ? 'active' : '' ?>">
                <i class="fas fa-question-circle"></i>
                <span>Bantuan</span>
            </a>
        </li>
    </ul>
</aside>
