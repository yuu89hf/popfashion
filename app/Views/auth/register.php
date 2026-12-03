<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="login-shell">
    <div class="login-card" style="max-width: 560px;">
        <div class="login-header">
            <div style="font-size: 20px; font-weight: 700; letter-spacing: 6px; margin-bottom: 10px;">POP FASHION</div>
            <h2>Registrasi Pelanggan</h2>
            <p>Buat akun baru untuk checkout cepat dan riwayat transaksi</p>
        </div>

        <form action="<?= site_url('register') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-12 md:col-6">
                    <label class="tpl-label">Nama Lengkap</label>
                    <input type="text" name="name" value="<?= esc(old('name')) ?>" class="form-control" required>
                </div>
                <div class="col-12 md:col-6">
                    <label class="tpl-label">No. Telepon / WA</label>
                    <input type="text" name="phone" value="<?= esc(old('phone')) ?>" class="form-control" placeholder="08xxxxxxxxxx" required>
                </div>
                <div class="col-12">
                    <label class="tpl-label">Email</label>
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="tpl-label">Alamat Pengiriman</label>
                    <textarea name="address" rows="2" class="form-control" placeholder="Jalan, kecamatan, kota, kode pos" required><?= esc(old('address')) ?></textarea>
                </div>
                <div class="col-12 md:col-6">
                    <label class="tpl-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                </div>
                <div class="col-12 md:col-6">
                    <label class="tpl-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirm" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn-dark-tpl w-100 mt-4">Daftar Akun</button>
        </form>

        <div class="text-center small mt-4 text-muted">
            Sudah punya akun? <a href="<?= site_url('login') ?>" class="text-dark fw-bold text-decoration-none">Masuk di sini</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
