<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="tpl-container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h2 class="title-bg" style="font-size: 28px;">SHOPPING</h2>
            <h1 class="title-main mb-0" style="font-size: 38px;">CART</h1>
        </div>
        <a href="<?= site_url('products') ?>" class="btn-line">&larr; Lanjut Belanja</a>
    </div>

    <?php if (empty($items)): ?>
        <div class="pf-card p-5 text-center">
            <h4 class="fw-bold mb-2">Keranjangmu masih kosong</h4>
            <p class="text-muted mb-4">Yuk pilih hoodie dan streetwear favoritmu dari katalog Pop Fashion.</p>
            <a href="<?= site_url('products') ?>" class="btn btn-pf-teal px-4">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="pf-card">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light small text-uppercase">
                                <tr>
                                    <th class="ps-4">Produk</th>
                                    <th>Harga</th>
                                    <th style="width: 150px;">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="pe-4 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?= product_image_url($item['image']) ?>" alt="<?= esc($item['name']) ?>" class="rounded border object-fit-cover" style="width: 60px; height: 72px;">
                                                <div>
                                                    <a href="<?= site_url('products/' . $item['slug']) ?>" class="fw-semibold text-dark text-decoration-none d-block">
                                                        <?= esc($item['name']) ?>
                                                    </a>
                                                    <span class="pf-badge pf-badge-muted mt-1">Size <?= esc($item['size']) ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="pf-price small"><?= format_rupiah($item['unit_price']) ?></td>
                                        <td>
                                            <form action="<?= site_url('cart/update/' . $item['id']) ?>" method="post" class="d-flex gap-1">
                                                <?= csrf_field() ?>
                                                <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= max(1, (int) $item['stock']) ?>" data-unit-price="<?= (int) $item['unit_price'] ?>" class="form-control form-control-sm pf-tabular cart-qty-input" style="width: 68px;">
                                                <button type="submit" class="btn btn-sm btn-outline-dark">Ubah</button>
                                            </form>
                                        </td>
                                        <td class="text-end fw-semibold pf-price cart-row-total"><?= format_rupiah($item['line_total']) ?></td>
                                        <td class="pe-4 text-end">
                                            <form action="<?= site_url('cart/remove/' . $item['id']) ?>" method="post">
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

            <div class="col-lg-4">
                <div class="pf-card p-4">
                    <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>

                    <?php if ($subtotal >= $freeShippingThreshold): ?>
                        <div class="alert alert-success py-2 small mb-3">
                            Kamu dapat <strong>Gratis Ongkir Reguler</strong>!
                        </div>
                    <?php else: ?>
                        <div class="alert alert-light border py-2 small mb-3">
                            Tambah <strong><?= format_rupiah($freeShippingThreshold - $subtotal) ?></strong> lagi untuk Gratis Ongkir Reguler.
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal Produk</span>
                        <span id="cartSubtotalDisplay" class="fw-bold pf-price"><?= format_rupiah($subtotal) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 small text-muted">
                        <span>Biaya Pengiriman</span>
                        <span>Dihitung saat checkout</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold">Estimasi Total</span>
                        <span id="cartGrandDisplay" class="fs-5 fw-bold pf-price"><?= format_rupiah($subtotal) ?></span>
                    </div>

                    <a href="<?= site_url('checkout') ?>" class="btn btn-pf-teal w-100 py-2">Lanjut ke Checkout &rarr;</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const inputs = document.querySelectorAll('.cart-qty-input');
    if (!inputs.length) return;

    function formatRp(num) {
        return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function recalcCart() {
        let sum = 0;
        inputs.forEach(function (inp) {
            const unit = parseInt(inp.dataset.unitPrice || '0', 10);
            const qty  = Math.max(1, parseInt(inp.value || '1', 10) || 1);
            const line = unit * qty;
            sum += line;
            const row = inp.closest('tr');
            if (row) {
                const cell = row.querySelector('.cart-row-total');
                if (cell) cell.textContent = formatRp(line);
            }
        });
        const subEl   = document.getElementById('cartSubtotalDisplay');
        const grandEl = document.getElementById('cartGrandDisplay');
        if (subEl) subEl.textContent = formatRp(sum);
        if (grandEl) grandEl.textContent = formatRp(sum);
    }

    inputs.forEach(inp => inp.addEventListener('input', recalcCart));
})();
</script>
<?= $this->endSection() ?>
