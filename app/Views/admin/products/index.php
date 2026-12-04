<?php $pageHeading = 'Kelola Produk & Stok'; ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="card card-outline card-primary">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h3 class="card-title mb-0">Daftar Produk &amp; Stok</h3>
        <a href="<?= site_url('admin/products/create') ?>" class="btn btn-sm btn-primary ms-auto">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0 <?= ! empty($products) ? 'pf-datatable' : '' ?> w-100">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th class="ps-3 all">Produk</th>
                        <th class="min-tablet">Kategori</th>
                        <th class="text-end all">Harga</th>
                        <th style="width: 175px;" data-orderable="false" class="min-tablet-l">Kelola Stok</th>
                        <th class="pe-3 text-end all" data-orderable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= product_image_url($prod['image']) ?>" alt="<?= esc($prod['name']) ?>" class="rounded border object-fit-cover" style="width: 48px; height: 60px;">
                                    <div>
                                        <div class="fw-semibold small"><?= esc($prod['name']) ?></div>
                                        <div class="small text-muted pf-mono">
                                            <?= esc($prod['sku']) ?>
                                            <?php if ($prod['is_featured']): ?>
                                                <span class="badge text-bg-info ms-1">Featured</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="small"><?= esc($prod['category_name'] ?? '-') ?></td>
                            <td class="text-end fw-semibold pf-price small"><?= format_rupiah($prod['price']) ?></td>
                            <td>
                                <form action="<?= site_url('admin/products/' . $prod['id'] . '/stock') ?>" method="post" class="d-flex gap-1">
                                    <?= csrf_field() ?>
                                    <input type="number" name="stock" value="<?= (int) $prod['stock'] ?>" min="0" class="form-control form-control-sm pf-tabular" style="width: 74px;">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                                </form>
                            </td>
                            <td class="pe-3 text-end text-nowrap">
                                <a href="<?= site_url('admin/products/' . $prod['id'] . '/edit') ?>" class="btn btn-sm btn-outline-dark">Edit</a>
                                <form action="<?= site_url('admin/products/' . $prod['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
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

<?= $this->endSection() ?>
