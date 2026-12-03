<?php $pageHeading = 'Dashboard Admin'; ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<!-- AdminLTE Small Boxes (KPI) -->
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3 class="pf-price fs-4"><?= format_rupiah($totalRevenue) ?></h3>
                <p>Total Omzet</p>
            </div>
            <i class="small-box-icon bi bi-cash-stack"></i>
            <a href="<?= site_url('admin/reports') ?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Lihat Laporan <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3 class="pf-tabular"><?= (int) $totalOrders ?></h3>
                <p>Total Pesanan (<?= (int) $pendingOrders ?> menunggu)</p>
            </div>
            <i class="small-box-icon bi bi-cart-check"></i>
            <a href="<?= site_url('admin/orders') ?>" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                Kelola Pesanan <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3 class="pf-tabular"><?= (int) $totalProducts ?></h3>
                <p>Produk (<?= (int) $totalCategories ?> kategori)</p>
            </div>
            <i class="small-box-icon bi bi-box-seam"></i>
            <a href="<?= site_url('admin/products') ?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Kelola Produk <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-dark">
            <div class="inner">
                <h3 class="pf-tabular"><?= (int) $totalCustomers ?></h3>
                <p>Pelanggan Terdaftar</p>
            </div>
            <i class="small-box-icon bi bi-people"></i>
            <a href="<?= site_url('admin/customers') ?>" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Data Pelanggan <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Pesanan Terbaru</h3>
                <a href="<?= site_url('admin/orders') ?>" class="btn btn-sm btn-outline-primary ms-auto">Semua Pesanan</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th class="ps-3">Kode</th>
                                <th class="d-none d-sm-table-cell">Pelanggan</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                                <th class="pe-3 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentOrders)): ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted small">Belum ada pesanan masuk.</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentOrders as $order): ?>
                                    <?php
                                        $badgeMap = [
                                            'pending'    => 'text-bg-warning',
                                            'processing' => 'text-bg-info',
                                            'shipped'    => 'text-bg-primary',
                                            'completed'  => 'text-bg-success',
                                            'cancelled'  => 'text-bg-danger',
                                        ];
                                        $ordBadge = order_status_badge($order['order_status']);
                                        $bsClass  = $badgeMap[$order['order_status']] ?? 'text-bg-secondary';
                                    ?>
                                    <tr>
                                        <td class="ps-3 fw-semibold pf-mono small">
                                            <?= esc($order['order_code']) ?>
                                            <div class="d-sm-none fw-normal text-muted" style="font-size: 11px;"><?= esc($order['customer_name'] ?? $order['recipient_name']) ?></div>
                                        </td>
                                        <td class="small d-none d-sm-table-cell"><?= esc($order['customer_name'] ?? $order['recipient_name']) ?></td>
                                        <td><span class="badge <?= $bsClass ?>"><?= esc($ordBadge['label']) ?></span></td>
                                        <td class="text-end fw-semibold pf-price small"><?= format_rupiah($order['total_amount']) ?></td>
                                        <td class="pe-3 text-end">
                                            <a href="<?= site_url('admin/orders/' . $order['order_code']) ?>" class="btn btn-sm btn-outline-dark">Kelola</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-outline card-warning">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Peringatan Stok Rendah</h3>
                <a href="<?= site_url('admin/products') ?>" class="btn btn-sm btn-outline-secondary ms-auto">Kelola Stok</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($lowStockProducts)): ?>
                    <div class="p-4 text-center small text-muted">Semua stok produk dalam kondisi aman (&gt; 10 pcs).</div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($lowStockProducts as $prod): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="me-2">
                                    <div class="small fw-semibold"><?= esc($prod['name']) ?></div>
                                    <div class="small text-muted pf-mono"><?= esc($prod['sku']) ?></div>
                                </div>
                                <span class="badge <?= (int) $prod['stock'] <= 5 ? 'text-bg-danger' : 'text-bg-warning' ?> pf-tabular">
                                    <?= (int) $prod['stock'] ?> pcs
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
