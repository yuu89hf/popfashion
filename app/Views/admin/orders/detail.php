<?php $pageHeading = 'Detail Pesanan ' . $order['order_code']; ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="mb-3">
    <a href="<?= site_url('admin/orders') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pesanan
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-outline card-primary mb-4">
            <div class="card-header">
                <h3 class="card-title mb-0">Item Pesanan</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th class="ps-3">Produk</th>
                                <th>Size</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="pe-3 text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td class="ps-3 fw-semibold small"><?= esc($item['product_name']) ?></td>
                                    <td><span class="badge text-bg-secondary"><?= esc($item['size']) ?></span></td>
                                    <td class="text-end pf-price small"><?= format_rupiah($item['unit_price']) ?></td>
                                    <td class="text-center pf-tabular small"><?= (int) $item['quantity'] ?></td>
                                    <td class="pe-3 text-end fw-bold pf-price small"><?= format_rupiah($item['line_total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">Subtotal</span>
                    <span class="pf-price fw-semibold"><?= format_rupiah($order['subtotal']) ?></span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Ongkir (<?= esc($order['shipping_method']) ?>)</span>
                    <span class="pf-price fw-semibold"><?= format_rupiah($order['shipping_cost']) ?></span>
                </div>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total</span>
                    <span class="pf-price"><?= format_rupiah($order['total_amount']) ?></span>
                </div>
            </div>
        </div>

        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h3 class="card-title mb-0">Informasi Pengiriman</h3>
            </div>
            <div class="card-body">
                <div class="small mb-1"><strong>Penerima:</strong> <?= esc($order['recipient_name']) ?> (<?= esc($order['recipient_phone']) ?>)</div>
                <div class="small mb-1"><strong>Alamat:</strong> <?= nl2br(esc($order['shipping_address'])) ?></div>
                <div class="small mb-1"><strong>Metode Pembayaran:</strong> <?= esc($order['payment_method']) ?></div>
                <?php if (! empty($order['notes'])): ?>
                    <div class="small text-muted mt-2"><strong>Catatan:</strong> <?= esc($order['notes']) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title mb-0">Perbarui Status Pesanan</h3>
            </div>
            <div class="card-body">
                <?php $isFinalOrder = in_array($order['order_status'], ['completed', 'cancelled'], true); ?>
                <?php if ($isFinalOrder): ?>
                    <div class="alert alert-secondary small mb-3">
                        Status pesanan sudah final (<strong><?= esc($orderStatuses[$order['order_status']] ?? $order['order_status']) ?></strong>) dan tidak bisa diubah lagi.
                    </div>
                <?php endif; ?>
                <form action="<?= site_url('admin/orders/' . $order['order_code'] . '/status') ?>" method="post" onsubmit="return confirm('Simpan perubahan status pesanan ini?');">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status Pembayaran</label>
                        <select name="payment_status" class="form-select" <?= $isFinalOrder ? 'disabled' : '' ?>>
                            <?php foreach ($paymentStatuses as $key => $label): ?>
                                <?php $disablePayOpt = ($order['payment_status'] === 'paid' && $key === 'unpaid'); ?>
                                <option value="<?= esc($key) ?>" <?= $order['payment_status'] === $key ? 'selected' : '' ?> <?= $disablePayOpt ? 'disabled' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Status Pesanan</label>
                        <select name="order_status" class="form-select" <?= $isFinalOrder ? 'disabled' : '' ?>>
                            <?php foreach ($orderStatuses as $key => $label): ?>
                                <option value="<?= esc($key) ?>" <?= $order['order_status'] === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" <?= $isFinalOrder ? 'disabled' : '' ?>>Simpan Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
