<!doctype html>
<html lang="id" data-lte-color-mode="off">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= esc($title ?? 'Admin Login - Pop Fashion Console') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>" />
</head>
<body class="login-page bg-body-secondary">
<main class="login-box">
    <div class="login-logo">
        <a href="<?= site_url('/') ?>"><b>Pop Fashion</b> Admin</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Masuk untuk mengakses Pop Fashion Console</p>

            <?php if ($err = session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2 small"><?= esc($err) ?></div>
            <?php endif; ?>
            <?php if ($errs = session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        <?php foreach ((array) $errs as $e): ?>
                            <li><?= esc($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('admin/login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="input-group mb-3">
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" placeholder="Email Administrator" required autofocus />
                    <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required />
                    <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                </div>
                <div class="d-grid gap-2 mb-3">
                    <button type="submit" class="btn btn-primary">Sign In</button>
                </div>
            </form>

            <div class="p-2 bg-light border rounded small text-muted mb-2">
                <div class="fw-semibold text-dark">Akun Admin Demo:</div>
                <div>Email: <code>admin@popfashion.id</code></div>
                <div>Password: <code>admin123</code></div>
            </div>

            <p class="mb-0 text-center small">
                <a href="<?= site_url('/') ?>" class="text-decoration-none">&larr; Kembali ke Toko Pop Fashion</a>
            </p>
        </div>
    </div>
</main>

<script type="module" src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/js/adminlte.min.js') ?>"></script>
</body>
</html>
