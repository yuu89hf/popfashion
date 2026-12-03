<?php $pageHeading = 'Kelola Pesanan'; ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="<?= site_url('admin/orders') ?>" class="btn btn-sm <?= $activeStatus === '' ? 'btn-primary' : 'btn-outline-secondary' ?>">Semua</a>
    <?php foreach ($statusList as $key => $label): ?>
        <a href="<?= site_url('admin/orders?status=' . urlencode($key)) ?>" class="btn btn-sm <?= $activeStatus === $key ? 'btn-primary' : 'btn-outline-secondary' ?>">
            <?= esc($label) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title mb-0">Daftar Pesanan Masuk</h3>
    </div>
    <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 <?= ! empty($orders) ? 'pf-datatable' : '' ?> w-100">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th class="ps-3 all">Kode Pesanan</th>
                        <th class="min-tablet">Pelanggan</th>
                        <th class="min-desktop">Tanggal</th>
                        <th class="min-tablet-l">Pembayaran</th>
                        <th class="all">Status</th>
                        <th class="text-end min-tablet">Total</th>
                        <th class="pe-3 text-end all" data-orderable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted small">Tidak ada pesanan pada filter ini.</td></tr>
                    <?php else: ?>
                        <?php
                            $badgeMap = [
                                'pending'    => 'text-bg-warning',
                                'processing' => 'text-bg-info',
                                'shipped'    => 'text-bg-primary',
                                'completed'  => 'text-bg-success',
                                'cancelled'  => 'text-bg-danger',
                            ];
                        ?>
                        <?php foreach ($orders as $order): ?>
                            <?php
                                $payBadge = payment_status_badge($order['payment_status']);
                                $ordBadge = order_status_badge($order['order_status']);
                                $ordBs    = $badgeMap[$order['order_status']] ?? 'text-bg-secondary';
                                $payBs    = $order['payment_status'] === 'paid' ? 'text-bg-success' : 'text-bg-warning';
                            ?>
                            <tr>
                                <td class="ps-3 fw-bold pf-mono small"><?= esc($order['order_code']) ?></td>
                                <td class="small">
                                    <div class="fw-semibold"><?= esc($order['recipient_name']) ?></div>
                                    <div class="text-muted"><?= esc($order['customer_email'] ?? '') ?></div>
                                </td>
                                <td class="small text-muted pf-tabular"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                                <td><span class="badge <?= $payBs ?>"><?= esc($payBadge['label']) ?></span></td>
                                <td><span class="badge <?= $ordBs ?>"><?= esc($ordBadge['label']) ?></span></td>
                                <td class="text-end fw-bold pf-price small"><?= format_rupiah($order['total_amount']) ?></td>
                                <td class="pe-3 text-end">
                                    <a href="<?= site_url('admin/orders/' . $order['order_code']) ?>" class="btn btn-sm btn-dark">Detail &amp; Status</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
    </div>
</div>

<?= $this->endSection() ?>
