<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="tpl-container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h2 class="title-bg" style="font-size: 28px;">TRANSACTION</h2>
            <h1 class="title-main mb-0" style="font-size: 38px;">ORDER HISTORY</h1>
        </div>
        <a href="<?= site_url('products') ?>" class="btn-line">Belanja Lagi &rarr;</a>
    </div>

    <?php if (empty($orders)): ?>
        <div class="pf-card p-5 text-center">
            <h4 class="fw-bold mb-2">Belum ada transaksi</h4>
            <p class="text-muted mb-4">Pesanan yang kamu buat akan muncul di halaman ini lengkap dengan invoice-nya.</p>
            <a href="<?= site_url('products') ?>" class="btn btn-pf-dark">Lihat Katalog</a>
        </div>
    <?php else: ?>
        <div class="pf-card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th class="ps-4">Kode Pesanan</th>
                            <th>Tanggal</th>
                            <th>Metode Bayar</th>
                            <th>Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th class="text-end">Total</th>
                            <th class="pe-4 text-end">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <?php
                                $payBadge = payment_status_badge($order['payment_status']);
                                $ordBadge = order_status_badge($order['order_status']);
                            ?>
                            <tr>
                                <td class="ps-4 fw-bold pf-mono"><?= esc($order['order_code']) ?></td>
                                <td class="small text-muted pf-tabular"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                                <td class="small"><?= esc($order['payment_method']) ?></td>
                                <td><span class="pf-badge <?= $payBadge['class'] ?>"><?= esc($payBadge['label']) ?></span></td>
                                <td><span class="pf-badge <?= $ordBadge['class'] ?>"><?= esc($ordBadge['label']) ?></span></td>
                                <td class="text-end fw-bold pf-price"><?= format_rupiah($order['total_amount']) ?></td>
                                <td class="pe-4 text-end">
                                    <a href="<?= site_url('orders/' . $order['order_code']) ?>" class="btn btn-sm btn-outline-dark">Invoice</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
