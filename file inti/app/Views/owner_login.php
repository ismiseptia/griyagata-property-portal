<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Owner - GriyaGata</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: radial-gradient(circle at top, rgba(59, 130, 246, .18), transparent 35%),
                        linear-gradient(135deg, #060b17, #111827);
            color: #edf2f7;
        }
        .login-card {
            max-width: 520px;
            width: 100%;
            background: rgba(15, 23, 42, .84);
            border: 1px solid rgba(255, 255, 255, .08);
            box-shadow: 0 30px 70px rgba(0, 0, 0, .35);
            backdrop-filter: blur(18px);
        }
        .form-control {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(148,163,184,.18);
            color: #f8fafc;
        }
        .form-control:focus {
            background: rgba(255,255,255,.12);
            color: #f8fafc;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, .25);
        }
        .text-muted {
            color: rgba(226, 232, 240, .7) !important;
        }
        .brand-badge {
            width: 66px;
            height: 66px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(59,130,246,.95), rgba(14,165,233,.55));
            box-shadow: 0 18px 40px rgba(59,130,246,.22);
        }
    </style>
</head>
<body>
    <div class="login-card rounded-4 p-5">
        <div class="text-center mb-4">
            <div class="brand-badge mx-auto mb-3">
                <i class="fa-solid fa-building text-white fs-4"></i>
            </div>
            <h1 class="h4 fw-bold mt-2">Login Owner</h1>
            <p class="text-muted">Akses dashboard Owner untuk melihat visualisasi finansial properti.</p>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger py-2"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success py-2"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('owner/login') ?>" method="POST" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="role" value="owner">

            <div class="mb-3">
                <label class="form-label">Username atau Email</label>
                <input type="text" class="form-control" name="email" placeholder="owner@domain.com atau owner" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Kata Sandi</label>
                <input type="password" class="form-control" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3 shadow">Masuk sebagai Owner</button>
        </form>

        <div class="text-center text-muted mt-4 small">
            <p>Masuk sebagai Admin? <a href="<?= base_url('admin/login') ?>" class="text-decoration-none text-white">Klik di sini</a></p>
            <p>Kembali ke <a href="<?= base_url('/') ?>" class="text-decoration-none text-white">Halaman Utama</a></p>
        </div>
    </div>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
