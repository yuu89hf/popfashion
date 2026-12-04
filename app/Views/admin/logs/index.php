<?php $pageHeading = 'Log Aktivitas Admin'; ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="card card-outline card-primary">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3 class="card-title mb-0">Riwayat Perubahan Admin</h3>
        </div>
        <div class="d-flex flex-wrap gap-1 ms-auto">
            <a href="<?= site_url('admin/logs') ?>" class="btn btn-sm <?= $activeAction === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">Semua</a>
            <?php foreach ($actionMeta as $key => $meta): ?>
                <a href="<?= site_url('admin/logs?action=' . urlencode($key)) ?>" class="btn btn-sm <?= $activeAction === $key ? 'btn-dark' : 'btn-outline-secondary' ?>">
                    <?= esc($meta['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0 <?= ! empty($logs) ? 'pf-datatable' : '' ?> w-100">
            <thead class="table-light small text-uppercase">
                <tr>
                    <th class="ps-3 all">Waktu</th>
                    <th class="min-tablet">Admin</th>
                    <th class="all">Aksi</th>
                    <th class="min-tablet">Objek</th>
                    <th class="all">Ringkasan</th>
                    <th class="min-desktop">Detail</th>
                    <th class="pe-3 min-desktop">IP</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted small">Belum ada aktivitas admin yang tercatat.</td></tr>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <?php
                            $meta       = $actionMeta[$log['action']] ?? ['label' => strtoupper($log['action']), 'badge' => 'text-bg-secondary'];
                            $entityName = $entityLabels[$log['entity_type']] ?? $log['entity_type'];
                            $detailsArr = ! empty($log['details']) ? json_decode((string) $log['details'], true) : null;
                        ?>
                        <tr>
                            <td class="ps-3 small text-muted pf-tabular text-nowrap" data-order="<?= esc($log['created_at']) ?>">
                                <?= date('d M Y H:i:s', strtotime((string) $log['created_at'])) ?>
                            </td>
                            <td class="small fw-semibold"><?= esc($log['admin_name']) ?></td>
                            <td><span class="badge <?= esc($meta['badge']) ?>"><?= esc($meta['label']) ?></span></td>
                            <td class="small text-nowrap">
                                <?= esc($entityName) ?>
                                <?php if (! empty($log['entity_id'])): ?>
                                    <span class="text-muted pf-mono">#<?= esc($log['entity_id']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="small"><?= esc($log['summary']) ?></td>
                            <td class="small text-muted" style="max-width: 280px;">
                                <?php if (is_array($detailsArr)): ?>
                                    <code class="small text-dark"><?= esc(json_encode($detailsArr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?></code>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="pe-3 small text-muted pf-mono"><?= esc($log['ip_address'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
