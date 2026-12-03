<?php $pageHeading = 'Kelola Kategori Produk'; ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title mb-0">Tambah Kategori Baru</h3>
            </div>
            <div class="card-body">
                <form action="<?= site_url('admin/categories') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kategori</label>
                        <input type="text" name="name" value="<?= esc(old('name')) ?>" class="form-control" placeholder="Misal: Cargo & Bottoms" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi Singkat</label>
                        <textarea name="description" rows="3" class="form-control"><?= esc(old('description')) ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Kategori</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h3 class="card-title mb-0">Daftar Kategori</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th class="ps-3">Kategori &amp; Deskripsi</th>
                                <th class="text-center">Produk</th>
                                <th class="pe-3 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td class="ps-3">
                                        <form action="<?= site_url('admin/categories/' . $cat['id'] . '/update') ?>" method="post" class="d-grid gap-1">
                                            <?= csrf_field() ?>
                                            <input type="text" name="name" value="<?= esc($cat['name']) ?>" class="form-control form-control-sm fw-semibold" style="min-width: 160px;">
                                            <div class="d-flex gap-1">
                                                <input type="text" name="description" value="<?= esc($cat['description']) ?>" class="form-control form-control-sm text-muted" style="min-width: 160px;" placeholder="Deskripsi...">
                                                <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">Update</button>
                                            </div>
                                        </form>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge text-bg-primary pf-tabular"><?= (int) $cat['product_count'] ?></span>
                                    </td>
                                    <td class="pe-3 text-end">
                                        <form action="<?= site_url('admin/categories/' . $cat['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus kategori ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
