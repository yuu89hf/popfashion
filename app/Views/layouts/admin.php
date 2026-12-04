<!doctype html>
<html lang="id" data-lte-color-mode="off">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= esc($title ?? 'Admin Console - Pop Fashion') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/datatables/dataTables.bootstrap5.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/datatables/responsive.bootstrap5.min.css') ?>" />
    <style>
        .pf-price, .pf-tabular, .pf-mono { font-variant-numeric: tabular-nums; }
        .dt-container { padding: 1rem; }
        table.dataTable td, table.dataTable th { vertical-align: middle; }
        @media (max-width: 575.98px) {
            .dt-container { padding: 0.75rem; }
            .small-box .inner h3 { font-size: 1.25rem !important; }
        }
        @media print {
            .no-print, .app-header, .app-sidebar, .app-footer, .app-content-header,
            .dt-search, .dt-length, .dt-info, .dt-paging {
                display: none !important;
            }
            .dt-container { padding: 0 !important; }
            .app-wrapper, .app-main {
                margin-left: 0 !important;
                padding-top: 0 !important;
                background: #ffffff !important;
            }
        }
    </style>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <!-- AdminLTE Header -->
    <nav class="app-header navbar navbar-expand bg-body no-print">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
                <li class="nav-item d-md-none">
                    <a href="<?= site_url('admin/dashboard') ?>" class="nav-link fw-semibold">Pop Fashion Admin</a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <a href="<?= site_url('admin/dashboard') ?>" class="nav-link">Dashboard</a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <a href="<?= site_url('/') ?>" class="nav-link" target="_blank">Lihat Toko</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item d-md-none">
                    <a href="<?= site_url('/') ?>" class="btn btn-sm btn-outline-secondary" aria-label="Lihat Toko" title="Lihat Toko">
                        <i class="bi bi-shop"></i><span class="d-none d-sm-inline ms-1">Toko</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Toggle fullscreen">
                        <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                        <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <span class="badge text-bg-dark me-1">Admin</span>
                    <span class="small fw-semibold me-2"><?= esc($authUser['name'] ?? 'Administrator') ?></span>
                </li>
                <li class="nav-item">
                    <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <!-- AdminLTE Sidebar -->
    <aside class="app-sidebar bg-body-secondary shadow no-print" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= site_url('admin/dashboard') ?>" class="brand-link">
                <img src="<?= base_url('assets/adminlte/img/AdminLTELogo.png') ?>" alt="Pop Fashion Logo" class="brand-image opacity-75 shadow" />
                <span class="brand-text fw-semibold">Pop Fashion</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2" aria-label="Main navigation">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false">
                    <li class="nav-header">UTAMA</li>
                    <li class="nav-item">
                        <a href="<?= site_url('admin/dashboard') ?>" class="nav-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">KATALOG &amp; STOK</li>
                    <li class="nav-item">
                        <a href="<?= site_url('admin/products') ?>" class="nav-link <?= ($activeMenu ?? '') === 'products' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-bag-check"></i>
                            <p>Produk &amp; Stok</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('admin/categories') ?>" class="nav-link <?= ($activeMenu ?? '') === 'categories' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-tags"></i>
                            <p>Kategori Produk</p>
                        </a>
                    </li>

                    <li class="nav-header">TRANSAKSI &amp; LAPORAN</li>
                    <li class="nav-item">
                        <a href="<?= site_url('admin/orders') ?>" class="nav-link <?= ($activeMenu ?? '') === 'orders' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-receipt"></i>
                            <p>Pesanan Masuk</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('admin/customers') ?>" class="nav-link <?= ($activeMenu ?? '') === 'customers' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Pelanggan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('admin/reports') ?>" class="nav-link <?= ($activeMenu ?? '') === 'reports' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-bar-chart-line"></i>
                            <p>Laporan Penjualan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('admin/logs') ?>" class="nav-link <?= ($activeMenu ?? '') === 'logs' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-clock-history"></i>
                            <p>Log Aktivitas</p>
                        </a>
                    </li>

                    <li class="nav-header">TOKO</li>
                    <li class="nav-item">
                        <a href="<?= site_url('/') ?>" class="nav-link">
                            <i class="nav-icon bi bi-shop"></i>
                            <p>Lihat Toko</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- AdminLTE Main Content -->
    <main class="app-main">
        <div class="app-content-header no-print">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h3 class="mb-0 fw-semibold"><?= esc($pageHeading ?? 'Admin Console') ?></h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end mb-0">
                            <li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?= esc($pageHeading ?? 'Console') ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <?php if ($msg = session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                        <?= esc($msg) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if ($err = session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                        <?= esc($err) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if ($errs = session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                        <ul class="mb-0 ps-3">
                            <?php foreach ((array) $errs as $e): ?>
                                <li><?= esc($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </main>

    <!-- AdminLTE Footer -->
    <footer class="app-footer no-print">
        <div class="float-end d-none d-sm-inline">AdminLTE v4.10.4</div>
        <strong>Copyright &copy; <?= date('Y') ?> <a href="<?= site_url('/') ?>" class="text-decoration-none">Pop Fashion</a>.</strong>
    </footer>
</div>

<script type="module" src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/js/adminlte.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/responsive.bootstrap5.min.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && jQuery.fn.DataTable) {
        jQuery('.pf-datatable').each(function () {
            jQuery(this).DataTable({
                responsive: true,
                autoWidth: false,
                pageLength: 10,
                ordering: true,
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_',
                    info: 'Menampilkan _START_-_END_ dari _TOTAL_',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: { next: '›', previous: '‹' }
                }
            });
        });
    }
});
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
