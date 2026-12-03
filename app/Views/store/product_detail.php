<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="tpl-container">
    <div class="mb-4">
        <a href="<?= site_url('products') ?>" class="btn-line">&larr; Back to Catalog</a>
    </div>

    <div class="split-layout align-items-start">
        <div class="split-left">
            <div class="border bg-light mb-3 position-relative" style="aspect-ratio: 4/5; overflow: hidden; cursor: zoom-in;" data-bs-toggle="modal" data-bs-target="#zoomModal">
                <img id="mainProductImg" src="<?= product_image_url($galleryImages[0] ?? $product['image']) ?>" alt="<?= esc($product['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                <span class="pf-badge pf-badge-teal position-absolute" style="bottom: 12px; right: 12px; opacity: 0.88;">Klik untuk Zoom</span>
            </div>

            <?php if (count($galleryImages) > 1): ?>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($galleryImages as $idx => $imgFile): ?>
                        <?php $imgUrl = product_image_url($imgFile); ?>
                        <button type="button"
                                class="btn p-0 rounded-0 product-thumb-btn <?= $idx === 0 ? 'border border-2 border-dark' : 'border' ?>"
                                style="width: 82px; height: 98px; overflow: hidden;"
                                data-src="<?= esc($imgUrl) ?>"
                                aria-label="Angle <?= $idx + 1 ?>">
                            <img src="<?= esc($imgUrl) ?>" alt="Angle <?= $idx + 1 ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="split-right">
            <div class="ticket-date mb-2"><?= esc($product['category_name'] ?? 'Collection') ?> &middot; SKU <?= esc($product['sku']) ?></div>
            <h1 class="title-main" style="font-size: clamp(26px, 3vw, 38px); margin-bottom: 14px;"><?= esc($product['name']) ?></h1>
            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                <div id="unitPriceDisplay" class="ticket-price pf-price mb-0" style="font-size: 24px;"><?= format_rupiah($product['price']) ?></div>
                <span id="sizeDeltaBadge" class="pf-badge pf-badge-muted">Size L &middot; Harga Dasar</span>
            </div>

            <p class="desc-text"><?= nl2br(esc($product['description'])) ?></p>

            <div class="mb-4">
                <?php if ((int) $product['stock'] > 0): ?>
                    <span class="pf-badge pf-badge-success">Tersedia &mdash; <?= (int) $product['stock'] ?> pcs</span>
                <?php else: ?>
                    <span class="pf-badge pf-badge-danger">Stok Habis</span>
                <?php endif; ?>
            </div>

            <form action="<?= site_url('cart/add') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="tpl-label mb-0">Pilih Ukuran</label>
                        <button type="button" class="btn-line" style="font-size: 11px;" data-bs-toggle="modal" data-bs-target="#sizeGuideModal">
                            Size Guide (S–2XL) &rarr;
                        </button>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($sizes as $idx => $sz): ?>
                            <?php
                                $szKey   = strtoupper(trim($sz));
                                $delta   = $sizeAdjustments[$szKey] ?? 0;
                                $tagText = $delta === 0 ? 'Base' : (($delta > 0 ? '+' : '-') . (abs($delta) / 1000) . 'rb');
                            ?>
                            <div>
                                <input class="pf-size-radio size-option-input" type="radio" name="size" id="size_<?= esc($sz) ?>" value="<?= esc($sz) ?>" data-delta="<?= (int) $delta ?>" <?= $idx === 2 || ($idx === 0 && count($sizes) < 3) ? 'checked' : '' ?>>
                                <label class="pf-size-label flex-column py-1" style="height: auto; min-width: 62px;" for="size_<?= esc($sz) ?>">
                                    <span><?= esc($sz) ?></span>
                                    <span style="font-size: 9px; font-weight: 500; opacity: 0.75;"><?= esc($tagText) ?></span>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="row g-3 align-items-end mb-3">
                    <div class="col-5 col-sm-4">
                        <label for="qtyInput" class="tpl-label">Jumlah</label>
                        <div class="input-group">
                            <button type="button" id="qtyMinusBtn" class="btn btn-outline-dark rounded-0 px-3" <?= (int) $product['stock'] <= 0 ? 'disabled' : '' ?>>&minus;</button>
                            <input type="number" id="qtyInput" name="quantity" value="1" min="1" max="<?= max(1, (int) $product['stock']) ?>" class="form-control text-center pf-tabular" <?= (int) $product['stock'] <= 0 ? 'disabled' : '' ?>>
                            <button type="button" id="qtyPlusBtn" class="btn btn-outline-dark rounded-0 px-3" <?= (int) $product['stock'] <= 0 ? 'disabled' : '' ?>>+</button>
                        </div>
                    </div>
                    <div class="col-7 col-sm-8">
                        <div class="border bg-light px-3 py-2 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="tpl-label mb-0" style="font-size: 10px;">Total Harga</div>
                                <div id="liveQtyBreakdown" class="small text-muted pf-tabular">1 &times; <?= format_rupiah($product['price']) ?></div>
                            </div>
                            <div id="liveTotalDisplay" class="fw-bold pf-price fs-5" style="color: var(--pf-accent);"><?= format_rupiah($product['price']) ?></div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <?php if ((int) $product['stock'] > 0): ?>
                        <button type="submit" class="btn-dark-tpl w-100">Tambah ke Keranjang</button>
                    <?php else: ?>
                        <button type="button" class="btn btn-secondary rounded-0 w-100 py-2" disabled>Stok Habis</button>
                    <?php endif; ?>
                </div>
            </form>

            <div class="section-gray p-3 mb-0 small text-muted">
                Gratis ongkir Reguler untuk total belanja minimal Rp 500.000. Mendukung Transfer Bank, QRIS/E-Wallet, dan COD.
            </div>
        </div>
    </div>

    <?php if (! empty($related)): ?>
        <div class="pt-4 border-top">
            <h2 class="title-bg" style="font-size: 28px;">RELATED</h2>
            <h3 class="title-main" style="font-size: 32px; margin-bottom: 10px;">YOU MAY ALSO LIKE</h3>
            <div class="ticket-grid">
                <?php foreach ($related as $item): ?>
                    <div class="ticket-card">
                        <a href="<?= site_url('products/' . $item['slug']) ?>" class="ticket-img-wrapper d-block">
                            <img src="<?= product_image_url($item['image']) ?>" alt="<?= esc($item['name']) ?>">
                        </a>
                        <div class="ticket-info">
                            <h3><?= esc($item['name']) ?></h3>
                            <p class="ticket-price pf-price mt-auto"><?= format_rupiah($item['price']) ?></p>
                            <a href="<?= site_url('products/' . $item['slug']) ?>" class="btn-dark-sm">Lihat Produk</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Lightbox Zoom Modal -->
<div class="modal fade" id="zoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content rounded-0 border-0 shadow">
            <div class="modal-header bg-dark text-white rounded-0">
                <h6 class="modal-title text-uppercase mb-0" style="font-size: 12px; letter-spacing: 2px;"><?= esc($product['name']) ?></h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 text-center bg-light">
                <img id="zoomModalImg" src="<?= product_image_url($galleryImages[0] ?? $product['image']) ?>" alt="<?= esc($product['name']) ?>" class="img-fluid" style="max-height: 80vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<!-- Size Guide Modal -->
<div class="modal fade" id="sizeGuideModal" tabindex="-1" aria-labelledby="sizeGuideLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-0 border-0 shadow">
            <div class="modal-header bg-dark text-white rounded-0">
                <h5 class="modal-title text-uppercase" style="font-size: 13px; letter-spacing: 2px;" id="sizeGuideLabel">Pop Fashion — Size Guide (S – 2XL)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <img src="<?= product_image_url('pop-fashion-size-chart.webp') ?>" alt="Size Chart Pop Fashion" class="img-fluid border">
                <p class="small text-muted mt-3 mb-0">Toleransi jahitan 1–2 cm. Potongan boxy unisex — pilih ukuran normal untuk tampilan relaxed.</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const mainImg = document.getElementById('mainProductImg');
    const zoomImg = document.getElementById('zoomModalImg');
    const thumbs  = document.querySelectorAll('.product-thumb-btn');

    thumbs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const src = btn.getAttribute('data-src');
            mainImg.src = src;
            zoomImg.src = src;
            thumbs.forEach(t => t.className = 'btn p-0 rounded-0 product-thumb-btn border');
            btn.className = 'btn p-0 rounded-0 product-thumb-btn border border-2 border-dark';
        });
    });

    // Live Size & Quantity Pricing
    const basePrice    = <?= (int) $product['price'] ?>;
    const maxStock     = <?= max(1, (int) $product['stock']) ?>;
    const sizeInputs   = document.querySelectorAll('.size-option-input');
    const qtyInput     = document.getElementById('qtyInput');
    const minusBtn     = document.getElementById('qtyMinusBtn');
    const plusBtn      = document.getElementById('qtyPlusBtn');
    const unitDisplay  = document.getElementById('unitPriceDisplay');
    const deltaBadge   = document.getElementById('sizeDeltaBadge');
    const breakdownEl  = document.getElementById('liveQtyBreakdown');
    const totalDisplay = document.getElementById('liveTotalDisplay');

    function formatRp(num) {
        return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function updatePricing() {
        const selected = document.querySelector('.size-option-input:checked');
        const sizeName = selected ? selected.value : 'L';
        const delta    = selected ? parseInt(selected.dataset.delta || '0', 10) : 0;
        const unit     = Math.max(1000, basePrice + delta);

        let qty = parseInt(qtyInput.value || '1', 10);
        if (isNaN(qty) || qty < 1) qty = 1;
        if (qty > maxStock) qty = maxStock;
        qtyInput.value = qty;

        unitDisplay.textContent = formatRp(unit);
        if (delta === 0) {
            deltaBadge.textContent = 'Size ' + sizeName + ' · Harga Dasar';
            deltaBadge.className = 'pf-badge pf-badge-muted';
        } else if (delta > 0) {
            deltaBadge.textContent = 'Size ' + sizeName + ' · +' + formatRp(delta);
            deltaBadge.className = 'pf-badge pf-badge-amber';
        } else {
            deltaBadge.textContent = 'Size ' + sizeName + ' · -' + formatRp(Math.abs(delta));
            deltaBadge.className = 'pf-badge pf-badge-success';
        }

        breakdownEl.textContent  = qty + ' × ' + formatRp(unit);
        totalDisplay.textContent = formatRp(unit * qty);
    }

    sizeInputs.forEach(inp => inp.addEventListener('change', updatePricing));
    qtyInput.addEventListener('input', updatePricing);
    if (minusBtn) {
        minusBtn.addEventListener('click', function () {
            qtyInput.value = Math.max(1, (parseInt(qtyInput.value || '1', 10) || 1) - 1);
            updatePricing();
        });
    }
    if (plusBtn) {
        plusBtn.addEventListener('click', function () {
            qtyInput.value = Math.min(maxStock, (parseInt(qtyInput.value || '1', 10) || 1) + 1);
            updatePricing();
        });
    }
    updatePricing();
})();
</script>
<?= $this->endSection() ?>
