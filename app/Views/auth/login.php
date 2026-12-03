<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="login-shell">
    <div class="login-card">
        <div class="login-header">
            <div style="font-size: 20px; font-weight: 700; letter-spacing: 6px; margin-bottom: 10px;">POP FASHION</div>
            <h2>Customer Login</h2>
            <p>Silakan masuk untuk berbelanja dan memantau pesanan</p>
        </div>

        <form action="<?= site_url('login') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="tpl-label" for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" placeholder="nama@email.com" required autofocus>
            </div>
            <div class="mb-4">
                <label class="tpl-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn-dark-tpl w-100">Masuk Ke Sistem</button>
        </form>

        <div class="text-center small mt-4 text-muted">
            Belum punya akun? <a href="<?= site_url('register') ?>" class="text-dark fw-bold text-decoration-none">Daftar Sekarang</a>
        </div>

        <div class="mt-4 p-3 bg-light border small text-muted">
            <div class="fw-bold text-dark mb-1">Akun Demo UAS:</div>
            <div>Customer: <code>customer@popfashion.id</code> / <code>customer123</code></div>
            <div>Admin: <a href="<?= site_url('admin/login') ?>" class="text-dark">Login Administrator</a></div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
