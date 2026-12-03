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
            <table class="table align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th class="ps-3 md:ps-4">Kode Pesanan</th>
                        <th class="d-none md:d-table-cell">Tanggal</th>
                        <th class="d-none lg:d-table-cell">Metode Bayar</th>
                        <th class="d-none sm:d-table-cell">Pembayaran</th>
                        <th>Status</th>
                        <th class="text-end d-none sm:d-table-cell">Total</th>
                        <th class="pe-3 md:pe-4 text-end">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <?php
                            $payBadge = payment_status_badge($order['payment_status']);
                            $ordBadge = order_status_badge($order['order_status']);
                        ?>
                        <tr>
                            <td class="ps-3 md:ps-4">
                                <div class="fw-bold pf-mono small"><?= esc($order['order_code']) ?></div>
                                <div class="md:d-none small text-muted pf-tabular" style="font-size: 11px;">
                                    <?= date('d M Y H:i', strtotime($order['created_at'])) ?>
                                </div>
                                <div class="sm:d-none small fw-bold pf-price mt-1" style="color: var(--pf-accent);">
                                    <?= format_rupiah($order['total_amount']) ?>
                                </div>
                            </td>
                            <td class="small text-muted pf-tabular d-none md:d-table-cell"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                            <td class="small d-none lg:d-table-cell"><?= esc($order['payment_method']) ?></td>
                            <td class="d-none sm:d-table-cell"><span class="pf-badge <?= $payBadge['class'] ?>"><?= esc($payBadge['label']) ?></span></td>
                            <td>
                                <span class="pf-badge <?= $ordBadge['class'] ?>"><?= esc($ordBadge['label']) ?></span>
                                <div class="sm:d-none mt-1">
                                    <span class="pf-badge <?= $payBadge['class'] ?>"><?= esc($payBadge['label']) ?></span>
                                </div>
                            </td>
                            <td class="text-end fw-bold pf-price d-none sm:d-table-cell"><?= format_rupiah($order['total_amount']) ?></td>
                            <td class="pe-3 md:pe-4 text-end">
                                <a href="<?= site_url('orders/' . $order['order_code']) ?>" class="btn btn-sm btn-outline-dark rounded-0">Invoice</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
