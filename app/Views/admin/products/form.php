<?php
    $isEdit      = ! empty($product);
    $pageHeading = $isEdit ? 'Edit Produk' : 'Tambah Produk Baru';
?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="mb-3">
    <a href="<?= site_url('admin/products') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Produk
    </a>
</div>

<div class="card card-outline card-primary" style="max-width: 840px;">
    <div class="card-header">
        <h3 class="card-title mb-0"><?= esc($pageHeading) ?></h3>
    </div>
    <div class="card-body">
        <form action="<?= $isEdit ? site_url('admin/products/' . $product['id'] . '/update') : site_url('admin/products') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Nama Produk</label>
                    <input type="text" name="name" value="<?= esc(old('name', $product['name'] ?? '')) ?>" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">SKU</label>
                    <input type="text" name="sku" value="<?= esc(old('sku', $product['sku'] ?? '')) ?>" class="form-control pf-mono" placeholder="PF-ZIP-011" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= (string) old('category_id', $product['category_id'] ?? '') === (string) $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Harga (Rp)</label>
                    <input type="number" name="price" value="<?= esc(old('price', $product['price'] ?? '')) ?>" min="1000" class="form-control pf-tabular" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Stok</label>
                    <input type="number" name="stock" value="<?= esc(old('stock', $product['stock'] ?? 10)) ?>" min="0" class="form-control pf-tabular" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Pilihan Ukuran (pisahkan koma)</label>
                    <input type="text" name="sizes" value="<?= esc(old('sizes', $product['sizes'] ?? 'S,M,L,XL,2XL')) ?>" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Gambar Produk (otomatis dikonversi ke WebP)</label>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.avif" class="form-control">
                    <?php if ($isEdit && ! empty($product['image'])): ?>
                        <div class="small text-muted mt-1">Saat ini: <code><?= esc($product['image']) ?></code></div>
                    <?php endif; ?>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Deskripsi Produk</label>
                    <textarea name="description" rows="4" class="form-control"><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="featuredCheck" <?= old('is_featured', $product['is_featured'] ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold" for="featuredCheck">
                            Tampilkan di bagian Featured Drop (Beranda)
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' ?></button>
                <a href="<?= site_url('admin/products') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
