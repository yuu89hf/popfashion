<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<?php
    $payBadge = payment_status_badge($order['payment_status']);
    $ordBadge = order_status_badge($order['order_status']);
    $steps    = ['pending' => 'Menunggu', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai'];
    $stepKeys = array_keys($steps);
    $curIdx   = array_search($order['order_status'], $stepKeys, true);
?>

<div class="tpl-container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
        <a href="<?= site_url('orders') ?>" class="btn-line">&larr; Riwayat Pesanan</a>
        <div class="d-flex gap-2">
            <?php if ($order['payment_status'] === 'unpaid' && $order['order_status'] !== 'cancelled'): ?>
                <form action="<?= site_url('orders/' . $order['order_code'] . '/pay') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-pf-amber">Simulasi Konfirmasi Bayar Sekarang</button>
                </form>
            <?php endif; ?>
            <button type="button" onclick="window.print()" class="btn btn-sm btn-pf-dark">Cetak Bukti Transaksi</button>
        </div>
    </div>

    <div class="pf-card p-4 p-md-5">
        <!-- Header Invoice -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-4 border-bottom">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-2">
                    <span class="pf-brand-mark">P!</span>
                    <span class="fw-bold fs-5">Pop Fashion</span>
                </div>
                <div class="small text-muted">Bukti Transaksi &amp; Detail Pesanan Resmi</div>
                <div class="fw-bold fs-4 pf-mono mt-1"><?= esc($order['order_code']) ?></div>
            </div>
            <div class="text-md-end">
                <div class="mb-2 d-flex flex-wrap gap-2 justify-content-md-end">
                    <span class="pf-badge <?= $payBadge['class'] ?>">Pembayaran: <?= esc($payBadge['label']) ?></span>
                    <span class="pf-badge <?= $ordBadge['class'] ?>">Pesanan: <?= esc($ordBadge['label']) ?></span>
                </div>
                <div class="small text-muted pf-tabular">Tanggal: <?= date('d M Y, H:i', strtotime($order['created_at'])) ?> WIB</div>
                <?php if (! empty($order['paid_at'])): ?>
                    <div class="small text-success pf-tabular">Dibayar: <?= date('d M Y, H:i', strtotime($order['paid_at'])) ?> WIB</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Order Progress Tracker -->
        <?php if ($order['order_status'] !== 'cancelled'): ?>
            <div class="py-4 border-bottom">
                <div class="row g-2 text-center">
                    <?php foreach ($stepKeys as $i => $key): ?>
                        <?php $reached = ($curIdx !== false && $i <= $curIdx); ?>
                        <div class="col-3">
                            <div class="p-2 rounded-3 small fw-semibold <?= $reached ? 'bg-dark text-white' : 'bg-light text-muted border' ?>">
                                <?= ($i + 1) . '. ' . esc($steps[$key]) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Recipient & Shipping Info -->
        <div class="row g-4 py-4 border-bottom">
            <div class="col-md-6">
                <div class="small text-uppercase text-muted fw-bold mb-2">Alamat Pengiriman</div>
                <div class="fw-bold"><?= esc($order['recipient_name']) ?></div>
                <div class="small text-muted mb-1"><?= esc($order['recipient_phone']) ?></div>
                <div class="small"><?= nl2br(esc($order['shipping_address'])) ?></div>
                <?php if (! empty($order['notes'])): ?>
                    <div class="small text-muted mt-2"><strong>Catatan:</strong> <?= esc($order['notes']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <div class="small text-uppercase text-muted fw-bold mb-2">Pengiriman &amp; Pembayaran</div>
                <div class="small mb-1"><strong>Kurir:</strong> <?= esc($order['shipping_method']) ?></div>
                <div class="small mb-2"><strong>Metode Bayar:</strong> <?= esc($order['payment_method']) ?></div>
                <?php if ($order['payment_status'] === 'unpaid' && $order['order_status'] !== 'cancelled'): ?>
                    <div class="p-3 rounded-3 bg-light border small">
                        <div class="fw-semibold text-dark mb-1">Instruksi Pembayaran (Simulasi)</div>
                        <div>Klik tombol <strong>"Simulasi Konfirmasi Bayar Sekarang"</strong> di kanan atas untuk menandai transaksi sebagai <strong>Lunas</strong> secara langsung.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Items Table -->
        <div class="table-responsive py-4">
            <table class="table align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th>Produk</th>
                        <th>Ukuran</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($item['product_name']) ?></td>
                            <td><span class="pf-badge pf-badge-muted"><?= esc($item['size']) ?></span></td>
                            <td class="text-end pf-price"><?= format_rupiah($item['unit_price']) ?></td>
                            <td class="text-center pf-tabular"><?= (int) $item['quantity'] ?></td>
                            <td class="text-end fw-semibold pf-price"><?= format_rupiah($item['line_total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="row justify-content-end pt-3 border-top">
            <div class="col-md-5">
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Subtotal Produk</span>
                    <span class="pf-price fw-semibold"><?= format_rupiah($order['subtotal']) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Biaya Pengiriman</span>
                    <span class="pf-price fw-semibold"><?= (int) $order['shipping_cost'] === 0 ? 'GRATIS' : format_rupiah($order['shipping_cost']) ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Total Pembayaran</span>
                    <span class="fs-4 fw-bold pf-price"><?= format_rupiah($order['total_amount']) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
