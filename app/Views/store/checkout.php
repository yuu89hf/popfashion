<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="tpl-container">
    <div class="mb-4">
        <h2 class="title-bg" style="font-size: 28px;">ORDER</h2>
        <h1 class="title-main mb-0" style="font-size: 38px;">CHECKOUT</h1>
    </div>

    <form action="<?= site_url('checkout') ?>" method="post">
        <?= csrf_field() ?>
        <div class="row g-4">
            <div class="col-12 lg:col-7 d-grid gap-4">
                <!-- Shipping Address -->
                <div class="pf-card p-4">
                    <h5 class="fw-bold mb-3">1. Alamat Pengiriman</h5>
                    <div class="row g-3">
                        <div class="col-12 md:col-6">
                            <label class="form-label small fw-semibold">Nama Penerima</label>
                            <input type="text" name="recipient_name" value="<?= esc(old('recipient_name', $user['name'] ?? '')) ?>" class="form-control" required>
                        </div>
                        <div class="col-12 md:col-6">
                            <label class="form-label small fw-semibold">No. Telepon / WhatsApp</label>
                            <input type="text" name="recipient_phone" value="<?= esc(old('recipient_phone', $user['phone'] ?? '')) ?>" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat Lengkap</label>
                            <textarea name="shipping_address" rows="3" class="form-control" placeholder="Nama jalan, nomor rumah, kecamatan, kota, kode pos" required><?= esc(old('shipping_address', $user['address'] ?? '')) ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Catatan Pengiriman (Opsional)</label>
                            <input type="text" name="notes" value="<?= esc(old('notes')) ?>" class="form-control" placeholder="Misal: titip di satpam / warna alternatif">
                        </div>
                    </div>
                </div>

                <!-- Shipping Method -->
                <div class="pf-card p-4">
                    <h5 class="fw-bold mb-3">2. Metode Pengiriman</h5>
                    <div class="d-grid gap-2">
                        <?php foreach ($shippingMethods as $key => $method): ?>
                            <?php
                                $effectiveCost = ($key === 'reguler' && $subtotal >= $freeShippingThreshold) ? 0 : $method['cost'];
                            ?>
                            <label class="border p-3 d-flex justify-content-between align-items-center gap-2" style="cursor: pointer;">
                                <div class="d-flex align-items-center gap-3 min-w-0">
                                    <input type="radio" name="shipping_method" value="<?= esc($key) ?>" data-cost="<?= $effectiveCost ?>" class="form-check-input mt-0 flex-shrink-0 shipping-radio" <?= old('shipping_method', 'reguler') === $key ? 'checked' : '' ?>>
                                    <div class="min-w-0">
                                        <div class="fw-semibold small"><?= esc($method['label']) ?></div>
                                        <div class="small text-muted"><?= esc($method['eta']) ?></div>
                                    </div>
                                </div>
                                <span class="fw-bold pf-price flex-shrink-0 text-nowrap">
                                    <?= $effectiveCost === 0 ? '<span class="pf-badge pf-badge-success">GRATIS</span>' : format_rupiah($effectiveCost) ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="pf-card p-4">
                    <h5 class="fw-bold mb-3">3. Metode Pembayaran</h5>
                    <div class="d-grid gap-2">
                        <?php foreach ($paymentMethods as $key => $pay): ?>
                            <label class="border p-3 d-flex align-items-start gap-3" style="cursor: pointer;">
                                <input type="radio" name="payment_method" value="<?= esc($key) ?>" class="form-check-input mt-1" <?= old('payment_method', 'qris') === $key ? 'checked' : '' ?>>
                                <div>
                                    <div class="fw-semibold"><?= esc($pay['label']) ?></div>
                                    <div class="small text-muted"><?= esc($pay['desc']) ?></div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-12 lg:col-5">
                <div class="pf-card p-4 lg:sticky-top" style="top: 24px;">
                    <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                    <div class="d-grid gap-3 mb-3">
                        <?php foreach ($items as $item): ?>
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="<?= product_image_url($item['image']) ?>" alt="<?= esc($item['name']) ?>" class="rounded border object-fit-cover" style="width: 48px; height: 60px;">
                                    <div>
                                        <div class="small fw-semibold"><?= esc($item['name']) ?></div>
                                        <div class="small text-muted">Size <?= esc($item['size']) ?> &times; <?= (int) $item['quantity'] ?></div>
                                    </div>
                                </div>
                                <div class="small fw-semibold pf-price text-nowrap"><?= format_rupiah($item['line_total']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Subtotal Produk</span>
                        <span class="fw-semibold pf-price"><?= format_rupiah($subtotal) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 small">
                        <span class="text-muted">Biaya Pengiriman</span>
                        <span id="shippingCostDisplay" class="fw-semibold pf-price">-</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold">Total Pembayaran</span>
                        <span id="grandTotalDisplay" class="fs-4 fw-bold pf-price" style="color: var(--pf-ink);">-</span>
                    </div>

                    <button type="submit" class="btn btn-pf-teal w-100 py-3">Buat Pesanan Sekarang</button>
                    <a href="<?= site_url('cart') ?>" class="btn btn-link w-100 text-muted small mt-2 text-decoration-none">Kembali ke Keranjang</a>
                </div>
            </div>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const subtotal = <?= (int) $subtotal ?>;
    const radios = document.querySelectorAll('.shipping-radio');
    const shipEl = document.getElementById('shippingCostDisplay');
    const totalEl = document.getElementById('grandTotalDisplay');

    function formatRp(num) {
        return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function refreshTotals() {
        const checked = document.querySelector('.shipping-radio:checked');
        const cost = checked ? parseInt(checked.dataset.cost, 10) : 0;
        shipEl.textContent = cost === 0 ? 'GRATIS' : formatRp(cost);
        totalEl.textContent = formatRp(subtotal + cost);
    }

    radios.forEach(r => r.addEventListener('change', refreshTotals));
    refreshTotals();
})();
</script>
<?= $this->endSection() ?>
