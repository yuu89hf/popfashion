<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="tpl-container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h2 class="title-bg">AVAILABLE</h2>
            <h1 class="title-main mb-0">ALL PRODUCTS</h1>
        </div>

        <form action="<?= site_url('products') ?>" method="get" class="d-flex gap-2" style="min-width: 280px;">
            <?php if ($activeCategory !== ''): ?>
                <input type="hidden" name="category" value="<?= esc($activeCategory) ?>">
            <?php endif; ?>
            <input type="search" name="q" value="<?= esc($activeSearch) ?>" class="form-control" placeholder="Cari hoodie, SKU...">
            <button type="submit" class="btn-dark-tpl" style="padding: 10px 20px;">Cari</button>
        </form>
    </div>

    <!-- Category Pills & Sort -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-4 border-bottom">
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= site_url('products' . ($activeSearch !== '' ? '?q=' . urlencode($activeSearch) : '')) ?>"
               class="pf-cat-pill <?= $activeCategory === '' ? 'active' : '' ?>">
                Semua
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= site_url('products?category=' . urlencode($cat['slug']) . ($activeSearch !== '' ? '&q=' . urlencode($activeSearch) : '')) ?>"
                   class="pf-cat-pill <?= $activeCategory === $cat['slug'] ? 'active' : '' ?>">
                    <?= esc($cat['name']) ?>
                    <span class="pf-cat-count pf-tabular">(<?= (int) $cat['product_count'] ?>)</span>
                </a>
            <?php endforeach; ?>
        </div>

        <form action="<?= site_url('products') ?>" method="get" class="d-flex align-items-center gap-2">
            <?php if ($activeSearch !== ''): ?>
                <input type="hidden" name="q" value="<?= esc($activeSearch) ?>">
            <?php endif; ?>
            <?php if ($activeCategory !== ''): ?>
                <input type="hidden" name="category" value="<?= esc($activeCategory) ?>">
            <?php endif; ?>
            <label for="sortSelect" class="tpl-label mb-0">Urutkan</label>
            <select id="sortSelect" name="sort" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="newest" <?= $activeSort === 'newest' ? 'selected' : '' ?>>Unggulan</option>
                <option value="price_asc" <?= $activeSort === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                <option value="price_desc" <?= $activeSort === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
            </select>
        </form>
    </div>

    <?php if (empty($products)): ?>
        <div class="section-gray text-center mt-4">
            <h4 class="fw-bold mb-2">Produk tidak ditemukan</h4>
            <p class="text-muted mb-4">Coba kata kunci lain atau reset filter kategori.</p>
            <a href="<?= site_url('products') ?>" class="btn-dark-tpl">Reset Filter</a>
        </div>
    <?php else: ?>
        <div class="ticket-grid">
            <?php foreach ($products as $product): ?>
                <div class="ticket-card">
                    <a href="<?= site_url('products/' . $product['slug']) ?>" class="ticket-img-wrapper d-block">
                        <img src="<?= product_image_url($product['image']) ?>" alt="<?= esc($product['name']) ?>">
                    </a>
                    <div class="ticket-info">
                        <p class="ticket-date"><?= esc($product['category_name'] ?? 'Collection') ?> &middot; <?= esc($product['sku']) ?></p>
                        <h3><?= esc($product['name']) ?></h3>
                        <p class="small text-muted mb-2">
                            <?= (int) $product['stock'] > 0 ? 'Stok tersedia: ' . (int) $product['stock'] . ' pcs' : 'Stok habis' ?>
                        </p>
                        <p class="ticket-price pf-price mt-auto"><?= format_rupiah($product['price']) ?></p>
                        <a href="<?= site_url('products/' . $product['slug']) ?>" class="btn-dark-sm">Detail &amp; Beli</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
