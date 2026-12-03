<?php $pageHeading = 'Laporan Transaksi Penjualan'; ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
    $exportQuery = http_build_query(array_filter([
        'start' => $startDate,
        'end'   => $endDate,
    ]));
    $exportUrl = site_url('admin/reports/export') . ($exportQuery !== '' ? '?' . $exportQuery : '');
?>

<div class="card mb-4 no-print">
    <div class="card-body">
        <form action="<?= site_url('admin/reports') ?>" method="get" class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                <input type="date" name="start" value="<?= esc($startDate) ?>" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                <input type="date" name="end" value="<?= esc($endDate) ?>" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-md-6 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-sm btn-dark">Filter</button>
                <a href="<?= site_url('admin/reports') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                <div class="ms-md-auto d-flex flex-wrap gap-2">
                    <a href="<?= esc($exportUrl) ?>" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-sm btn-primary">
                        <i class="bi bi-printer me-1"></i>Cetak Laporan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- AdminLTE Small Boxes -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3 class="pf-tabular"><?= (int) $totalOrders ?></h3>
                <p>Total Transaksi</p>
            </div>
            <i class="small-box-icon bi bi-receipt"></i>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3 class="pf-price fs-4"><?= format_rupiah($paidRevenue) ?></h3>
                <p>Omzet Lunas</p>
            </div>
            <i class="small-box-icon bi bi-check2-circle"></i>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3 class="pf-price fs-4"><?= format_rupiah($grossRevenue) ?></h3>
                <p>Total Kotor (Aktif)</p>
            </div>
            <i class="small-box-icon bi bi-wallet2"></i>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="small-box text-bg-dark">
            <div class="inner">
                <h3 class="pf-tabular"><?= (int) $completedOrders ?></h3>
                <p>Pesanan Selesai</p>
            </div>
            <i class="small-box-icon bi bi-box2-heart"></i>
        </div>
    </div>
</div>

<!-- Summary Breakdown Bars -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card card-outline card-primary h-100">
            <div class="card-header">
                <h3 class="card-title mb-0">Distribusi Status Pesanan</h3>
            </div>
            <div class="card-body">
                <?php $maxTrx = max(1, (int) $totalOrders); ?>
                <div class="d-grid gap-2">
                    <?php foreach ($statusBreakdown as $item): ?>
                        <?php $pct = (int) round(($item['count'] / $maxTrx) * 100); ?>
                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span><?= esc($item['label']) ?></span>
                                <span class="pf-tabular fw-semibold"><?= (int) $item['count'] ?> (<?= $pct ?>%)</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar text-bg-primary" role="progressbar" style="width: <?= $pct ?>%;" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-outline card-success h-100">
            <div class="card-header">
                <h3 class="card-title mb-0">Rekap Metode Pembayaran</h3>
            </div>
            <div class="card-body">
                <?php if (empty($paymentBreakdown)): ?>
                    <div class="small text-muted">Belum ada transaksi.</div>
                <?php else: ?>
                    <div class="d-grid gap-2">
                        <?php foreach ($paymentBreakdown as $method => $stat): ?>
                            <?php $pct = (int) round(($stat['count'] / $maxTrx) * 100); ?>
                            <div>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span><?= esc($method) ?></span>
                                    <span class="pf-tabular fw-semibold"><?= (int) $stat['count'] ?> trx &middot; <?= format_rupiah($stat['amount']) ?></span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar text-bg-success" role="progressbar" style="width: <?= $pct ?>%;" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card card-outline card-dark">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="card-title mb-0">Pop Fashion &mdash; Rekap Transaksi Penjualan</h3>
            <div class="small text-muted">
                Periode: <?= $startDate ?: 'Awal' ?> s/d <?= $endDate ?: 'Sekarang' ?>
            </div>
        </div>
        <div class="small text-muted ms-auto">Dicetak: <?= date('d M Y H:i') ?></div>
    </div>
    <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 <?= ! empty($transactions) ? 'pf-datatable' : '' ?> w-100">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th class="ps-3 all">Kode</th>
                        <th class="min-tablet">Tanggal</th>
                        <th class="min-tablet">Pelanggan</th>
                        <th class="min-desktop">Metode Bayar</th>
                        <th class="min-tablet-l">Bayar</th>
                        <th class="all">Status</th>
                        <th class="pe-3 text-end all">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted small">Tidak ada data transaksi pada periode ini.</td></tr>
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
                        <?php foreach ($transactions as $trx): ?>
                            <?php
                                $payBadge = payment_status_badge($trx['payment_status']);
                                $ordBadge = order_status_badge($trx['order_status']);
                                $ordBs    = $badgeMap[$trx['order_status']] ?? 'text-bg-secondary';
                                $payBs    = $trx['payment_status'] === 'paid' ? 'text-bg-success' : 'text-bg-warning';
                            ?>
                            <tr>
                                <td class="ps-3 fw-semibold pf-mono small"><?= esc($trx['order_code']) ?></td>
                                <td class="small pf-tabular"><?= date('d/m/Y H:i', strtotime($trx['created_at'])) ?></td>
                                <td class="small"><?= esc($trx['recipient_name']) ?></td>
                                <td class="small"><?= esc($trx['payment_method']) ?></td>
                                <td><span class="badge <?= $payBs ?>"><?= esc($payBadge['label']) ?></span></td>
                                <td><span class="badge <?= $ordBs ?>"><?= esc($ordBadge['label']) ?></span></td>
                                <td class="pe-3 text-end fw-bold pf-price small"><?= format_rupiah($trx['total_amount']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
    </div>
</div>

<?= $this->endSection() ?>
