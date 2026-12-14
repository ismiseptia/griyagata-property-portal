<nav class="admin-navbar">
    <div class="navbar-left">
        <button class="toggle-sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="navbar-title">
            <i class="fas fa-house"></i> 
            <?= $title ?? 'GriyaGata' ?>
        </div>
    </div>

    <div class="navbar-right">
        <!-- Notification -->
        <div class="navbar-item">
            <i class="fas fa-bell"></i>
            <span>Notifikasi</span>
        </div>

        <!-- User Menu -->
        <div class="user-menu">
            <button class="user-menu-btn">
                <i class="fas fa-user-circle"></i>
                <span><?= session()->get('user_name') ?? 'Admin' ?></span>
                <i class="fas fa-chevron-down"></i>
            </button>

            <div class="user-menu-dropdown">
                <a href="<?= base_url('/admin/profile') ?>">
                    <i class="fas fa-user"></i> Profile
                </a>
                <a href="<?= base_url('/admin/settings') ?>">
                    <i class="fas fa-cog"></i> Pengaturan
                </a>
                <hr style="margin: 8px 0;">
                <a href="<?= base_url('/auth/logout') ?>" style="color: #dc3545;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>
