<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Pop Fashion') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/swiper/swiper-bundle.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/glightbox/glightbox.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/pop-fashion.css?v=' . @filemtime(FCPATH . 'assets/css/pop-fashion.css')) ?>">
</head>
<body class="d-flex flex-column min-vh-100">

<header class="site-header no-print">
    <!-- Top Bar: Balanced 3-Column Grid (Mobile Hamburger + Centered Wordmark + Mobile Action) -->
    <div class="top-logo-container">
        <div class="top-bar-grid">
            <div class="d-flex justify-content-start">
                <button class="btn-logout md:d-none" type="button" data-bs-toggle="drawer" data-bs-target="#pfMobileNav" aria-controls="pfMobileNav" aria-label="Buka Menu">
                    &#9776; Menu
                </button>
            </div>

            <a href="<?= site_url('/') ?>" class="brand-wordmark">
                <span class="brand-wordmark-main">POP FASHION</span>
                <span class="brand-wordmark-sub d-none sm:d-inline">Streetwear &amp; Heavyweight Archive</span>
            </a>

            <div class="d-flex justify-content-end">
                <div class="md:d-none">
                    <?php if ($authUser && $authUser['role'] === 'customer'): ?>
                        <a href="<?= site_url('cart') ?>" id="mobileCartLink" class="btn-logout-solid">
                            Cart<?= ($cartCount ?? 0) > 0 ? ' (' . (int) $cartCount . ')' : '' ?>
                        </a>
                    <?php elseif ($authUser && $authUser['role'] === 'admin'): ?>
                        <a href="<?= site_url('admin/dashboard') ?>" class="btn-logout-solid">Admin</a>
                    <?php else: ?>
                        <a href="<?= site_url('login') ?>" class="btn-logout">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop Minimalist Navbar (Centered Menu under Wordmark) -->
    <nav class="pf-navbar-wrap d-none md:d-grid">
        <div></div>

        <ul class="nav-menu">
            <li><a href="<?= site_url('/') ?>" class="nav-link-tpl <?= uri_string() === '' ? 'active' : '' ?>">Home</a></li>
            <li><a href="<?= site_url('about') ?>" class="nav-link-tpl <?= uri_string() === 'about' ? 'active' : '' ?>">About</a></li>
            <li><a href="<?= site_url('products') ?>" class="nav-link-tpl <?= str_starts_with(uri_string(), 'products') ? 'active' : '' ?>">Catalog</a></li>
            <li><a href="<?= site_url('gallery') ?>" class="nav-link-tpl <?= uri_string() === 'gallery' ? 'active' : '' ?>">Gallery</a></li>
            <?php if ($authUser && $authUser['role'] === 'customer'): ?>
                <li>
                    <a href="<?= site_url('cart') ?>" id="navCartLink" class="nav-link-tpl <?= str_starts_with(uri_string(), 'cart') ? 'active' : '' ?>">
                        Cart<?= ($cartCount ?? 0) > 0 ? ' (' . (int) $cartCount . ')' : '' ?>
                    </a>
                </li>
                <li><a href="<?= site_url('orders') ?>" class="nav-link-tpl <?= str_starts_with(uri_string(), 'orders') ? 'active' : '' ?>">Orders</a></li>
            <?php endif; ?>
            <?php if ($authUser && $authUser['role'] === 'admin'): ?>
                <li><a href="<?= site_url('admin/dashboard') ?>" class="nav-link-tpl">Admin Console</a></li>
            <?php endif; ?>
        </ul>

        <div class="nav-auth justify-content-end">
            <?php if ($authUser): ?>
                <span class="small text-muted d-none lg:d-inline" style="font-size: 11px; letter-spacing: 1px; text-transform: uppercase;">
                    <?= esc($authUser['name']) ?>
                </span>
                <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?= site_url('login') ?>" class="btn-logout">Login</a>
                <a href="<?= site_url('register') ?>" class="btn-logout-solid">Register</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<!-- Bootstrap 6 Native Drawer Mobile Menu -->
<dialog class="drawer drawer-start no-print" id="pfMobileNav" aria-labelledby="pfMobileNavLabel">
    <div class="drawer-header border-bottom">
        <div>
            <div class="drawer-title fw-bold" id="pfMobileNavLabel" style="letter-spacing: 4px;">POP FASHION</div>
            <div class="small text-muted" style="font-size: 11px;">Streetwear Archive</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Tutup"></button>
    </div>
    <div class="drawer-body justify-content-between">
        <div>
            <form action="<?= site_url('products') ?>" method="get" class="d-flex gap-2 mb-3">
                <input type="search" name="q" value="<?= esc($activeSearch ?? '') ?>" class="form-control form-control-sm" placeholder="Cari hoodie, SKU...">
                <button type="submit" class="btn-dark-tpl" style="padding: 8px 14px;">Cari</button>
            </form>

            <ul class="list-unstyled mb-4">
                <li><a href="<?= site_url('/') ?>" class="drawer-nav-link <?= uri_string() === '' ? 'active' : '' ?>">Home</a></li>
                <li><a href="<?= site_url('about') ?>" class="drawer-nav-link <?= uri_string() === 'about' ? 'active' : '' ?>">About</a></li>
                <li><a href="<?= site_url('products') ?>" class="drawer-nav-link <?= str_starts_with(uri_string(), 'products') ? 'active' : '' ?>">Catalog</a></li>
                <li><a href="<?= site_url('gallery') ?>" class="drawer-nav-link <?= uri_string() === 'gallery' ? 'active' : '' ?>">Gallery</a></li>
                <?php if ($authUser && $authUser['role'] === 'customer'): ?>
                    <li>
                        <a href="<?= site_url('cart') ?>" class="drawer-nav-link <?= str_starts_with(uri_string(), 'cart') ? 'active' : '' ?>">
                            <span>Cart</span>
                            <?php if (($cartCount ?? 0) > 0): ?>
                                <span class="pf-badge pf-badge-teal"><?= (int) $cartCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li><a href="<?= site_url('orders') ?>" class="drawer-nav-link <?= str_starts_with(uri_string(), 'orders') ? 'active' : '' ?>">Orders</a></li>
                <?php endif; ?>
                <?php if ($authUser && $authUser['role'] === 'admin'): ?>
                    <li><a href="<?= site_url('admin/dashboard') ?>" class="drawer-nav-link">Admin Console</a></li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="pt-3 border-top d-grid gap-2">
            <?php if ($authUser): ?>
                <div class="small text-muted mb-1">Masuk sebagai <strong><?= esc($authUser['name']) ?></strong></div>
                <form action="<?= site_url('logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-logout w-100 justify-content-center">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?= site_url('login') ?>" class="btn-logout justify-content-center">Login</a>
                <a href="<?= site_url('register') ?>" class="btn-logout-solid justify-content-center">Register</a>
            <?php endif; ?>
        </div>
    </div>
</dialog>

<main class="flex-grow-1">
    <?php if (session()->getFlashdata('success') || session()->getFlashdata('error') || session()->getFlashdata('errors')): ?>
        <div class="tpl-container py-0 pt-4 no-print">
            <?php if ($msg = session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-0 border" role="alert">
                    <?= esc($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($err = session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-0 border" role="alert">
                    <?= esc($err) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($errs = session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-0 border" role="alert">
                    <ul class="mb-0 ps-3">
                        <?php foreach ((array) $errs as $e): ?>
                            <li><?= esc($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="site-footer no-print">
    <div class="footer-grid">
        <div class="footer-col">
            <div style="font-size: 18px; font-weight: 700; letter-spacing: 5px; margin-bottom: 10px;">POP FASHION</div>
            <p style="font-size: 13px; color: #aaaaaa; line-height: 1.7;">
                Platform e-commerce streetwear &amp; heavyweight hoodies dengan desain editorial minimalis, panduan ukuran presisi S–2XL, dan transaksi cepat.
            </p>
        </div>
        <div class="footer-col">
            <h4>Information</h4>
            <ul>
                <li><a href="<?= site_url('/') ?>">Home</a></li>
                <li><a href="<?= site_url('about') ?>">About</a></li>
                <li><a href="<?= site_url('products') ?>">Catalog</a></li>
                <li><a href="<?= site_url('gallery') ?>">Gallery</a></li>
                <li><a href="<?= site_url('cart') ?>">Shopping Cart</a></li>
                <li><a href="<?= site_url('admin/login') ?>">Admin Console</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Contacts</h4>
            <div class="footer-contact-item">Jl. Kemang Raya No. 76, Jakarta Selatan 12730</div>
            <div class="footer-contact-item">(021) 765-4321 / 0812-3456-7890</div>
            <div class="footer-contact-item">hello@popfashion.id</div>
        </div>
        <div class="footer-col">
            <h4>Collections</h4>
            <ul>
                <li><a href="<?= site_url('products?category=zip-up-hoodies') ?>">Zip-Up Hoodies</a></li>
                <li><a href="<?= site_url('products?category=y2k-graphic-series') ?>">Y2K Graphic Series</a></li>
                <li><a href="<?= site_url('products?category=heavyweight-essentials') ?>">Heavyweight Essentials</a></li>
                <li><a href="<?= site_url('products?category=limited-drop') ?>">Limited Drop</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; <?= date('Y') ?> Pop Fashion. All Rights Reserved. Built with CodeIgniter 4 &amp; SQLite3.
    </div>
</footer>

<script type="module" src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/htmx/htmx.min.js') ?>"></script>
<script src="<?= base_url('assets/swiper/swiper-bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/glightbox/glightbox.min.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
