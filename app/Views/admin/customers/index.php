<?php $pageHeading = 'Data Pelanggan'; ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title mb-0">Daftar Pelanggan Terdaftar</h3>
    </div>
    <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0 <?= ! empty($customers) ? 'pf-datatable' : '' ?> w-100">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th class="ps-3 all">Nama Pelanggan</th>
                        <th class="min-tablet">Email &amp; Telepon</th>
                        <th class="min-desktop">Alamat</th>
                        <th class="text-center min-tablet">Pesanan</th>
                        <th class="pe-3 text-end all">Total Belanja</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted small">Belum ada pelanggan terdaftar.</td></tr>
                    <?php else: ?>
                        <?php foreach ($customers as $cust): ?>
                            <tr>
                                <td class="ps-3 fw-semibold small">
                                    <?= esc($cust['name']) ?>
                                    <div class="text-muted fw-normal" style="font-size: 0.75rem;">Gabung: <?= date('d M Y', strtotime($cust['created_at'])) ?></div>
                                </td>
                                <td class="small">
                                    <div><?= esc($cust['email']) ?></div>
                                    <div class="text-muted"><?= esc($cust['phone'] ?? '-') ?></div>
                                </td>
                                <td class="small text-muted" style="max-width: 260px;"><?= esc($cust['address'] ?? '-') ?></td>
                                <td class="text-center pf-tabular"><span class="badge text-bg-primary"><?= (int) $cust['total_orders'] ?></span></td>
                                <td class="pe-3 text-end fw-bold pf-price small"><?= format_rupiah($cust['total_spent']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
    </div>
</div>

<?= $this->endSection() ?>
