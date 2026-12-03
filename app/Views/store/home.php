<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<?php
    $heroSlides = [];
    foreach ($featuredProducts as $prod) {
        $heroSlides[] = [
            'eyebrow'     => strtoupper($prod['category_name'] ?? 'POP FASHION'),
            'title'       => strtoupper($prod['name']),
            'description' => $prod['description'],
            'price'       => format_rupiah($prod['price']),
            'image'       => product_image_url($prod['image']),
            'url'         => site_url('products/' . $prod['slug']),
        ];
    }
    $firstSlide = $heroSlides[0] ?? [
        'eyebrow'     => 'POP FASHION',
        'title'       => 'COLLECTION 2026',
        'description' => 'Koleksi streetwear & heavyweight hoodies 400–440 GSM dengan potongan boxy unisex.',
        'price'       => 'Rp 429.000',
        'image'       => product_image_url('orbit-star-zip-hoodie-ash-grey.webp'),
        'url'         => site_url('products'),
    ];
    $totalSlides = max(1, count($heroSlides));
?>

<div class="tpl-container">
    <!-- Interactive Swiper Hero Split Slider (matching web-template/home.html) -->
    <section class="split-layout" id="heroSlider">
        <div class="split-left">
            <h2 class="title-bg" id="heroEyebrow"><?= esc($firstSlide['eyebrow']) ?></h2>
            <h1 class="title-main" id="heroTitle" style="font-size: clamp(24px, 3.8vw, 48px);"><?= esc($firstSlide['title']) ?></h1>
            <p class="desc-text" id="heroDesc"><?= esc($firstSlide['description']) ?></p>

            <div class="d-flex flex-wrap align-items-center gap-4 mb-2">
                <span class="ticket-price pf-price mb-0" id="heroPrice" style="font-size: 20px;"><?= esc($firstSlide['price']) ?></span>
                <a href="<?= esc($firstSlide['url']) ?>" id="heroLink" class="btn-line">View Product &nbsp; &rarr;</a>
            </div>

            <div class="controls-row">
                <div class="page-numbers pf-tabular">
                    <strong id="heroCurrent">01</strong> <span>/</span> <?= str_pad((string) $totalSlides, 2, '0', STR_PAD_LEFT) ?>
                </div>
                <button type="button" id="heroPrev" class="btn-nav-arrow" aria-label="Slide sebelumnya">&larr;</button>
                <button type="button" id="heroNext" class="btn-nav-arrow" aria-label="Slide berikutnya">&rarr;</button>
            </div>
        </div>

        <div class="split-right">
            <div class="swiper hero-swiper">
                <div class="swiper-wrapper">
                    <?php foreach ($heroSlides as $slide): ?>
                        <div class="swiper-slide">
                            <a href="<?= esc($slide['url']) ?>" class="d-block overflow-hidden">
                                <img src="<?= esc($slide['image']) ?>" alt="<?= esc($slide['title']) ?>" class="hero-slide-img">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Value Gray Section (matching web-template/about.html) -->
    <section class="section-gray">
        <h2 class="title-bg" style="font-size: 30px; margin-bottom: 28px;">Nilai Inti Pop Fashion</h2>
        <div class="grid-2">
            <div class="core-value-item">
                <h2>1</h2>
                <h4>Heavyweight 400–440 GSM</h4>
                <p>Setiap hoodie dirancang dengan bahan cotton fleece tebal, jahitan rapi, dan hardware metal pilihan agar tahan lama dipakai harian.</p>
            </div>
            <div class="core-value-item">
                <h2>2</h2>
                <h4>Transaksi Cepat &amp; Terjamin</h4>
                <p>Mendukung Transfer Bank, QRIS/E-Wallet, dan COD dengan ongkir transparan, gratis ongkir Reguler mulai Rp 500.000, serta bukti transaksi instan.</p>
            </div>
        </div>
    </section>

    <!-- Featured Products Grid (matching web-template/ticket.html) -->
    <section class="mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
                <h2 class="title-bg">AVAILABLE</h2>
                <h1 class="title-main mb-0">FEATURED DROP</h1>
            </div>
            <a href="<?= site_url('products') ?>" class="btn-line">All Products &nbsp; &rarr;</a>
        </div>

        <div class="ticket-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="ticket-card">
                    <a href="<?= site_url('products/' . $product['slug']) ?>" class="ticket-img-wrapper d-block">
                        <img src="<?= product_image_url($product['image']) ?>" alt="<?= esc($product['name']) ?>">
                    </a>
                    <div class="ticket-info">
                        <p class="ticket-date"><?= esc($product['category_name'] ?? 'Collection') ?> &middot; Stok <?= (int) $product['stock'] ?></p>
                        <h3><?= esc($product['name']) ?></h3>
                        <p class="ticket-price pf-price mt-auto"><?= format_rupiah($product['price']) ?></p>
                        <a href="<?= site_url('products/' . $product['slug']) ?>" class="btn-dark-sm">Lihat Produk</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Lookbook Gallery Strip (matching web-template/galery.html) -->
    <section class="pt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
                <h2 class="title-bg">LOOKBOOK</h2>
                <h1 class="title-main mb-0">GALLERY</h1>
            </div>
            <a href="<?= site_url('gallery') ?>" class="btn-line">Open Full Lookbook &nbsp; &rarr;</a>
        </div>
        <div class="swiper lookbook-swiper mt-4">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <a href="<?= site_url('gallery') ?>" class="gallery-item d-block"><img src="<?= product_image_url('orbit-star-zip-hoodie-ash-grey-balaclava.webp') ?>" alt="Lookbook 1"></a>
                </div>
                <div class="swiper-slide">
                    <a href="<?= site_url('gallery') ?>" class="gallery-item d-block"><img src="<?= product_image_url('orbit-star-balaclava-hoodie-dusty-rose-detail.webp') ?>" alt="Lookbook 2"></a>
                </div>
                <div class="swiper-slide">
                    <a href="<?= site_url('gallery') ?>" class="gallery-item d-block"><img src="<?= product_image_url('clasp-lock-heavyweight-hoodie-heather-grey-flatlay.webp') ?>" alt="Lookbook 3"></a>
                </div>
                <div class="swiper-slide">
                    <a href="<?= site_url('gallery') ?>" class="gallery-item d-block"><img src="<?= product_image_url('nova-star-stripe-hoodie-monochrome-open.webp') ?>" alt="Lookbook 4"></a>
                </div>
                <div class="swiper-slide">
                    <a href="<?= site_url('gallery') ?>" class="gallery-item d-block"><img src="<?= product_image_url('core-two-way-boxy-hoodie-jet-black-front.webp') ?>" alt="Lookbook 5"></a>
                </div>
            </div>
        </div>
    </section>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const slides = <?= json_encode($heroSlides, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    if (!slides.length || typeof Swiper === 'undefined') return;

    const eyebrowEl = document.getElementById('heroEyebrow');
    const titleEl   = document.getElementById('heroTitle');
    const descEl    = document.getElementById('heroDesc');
    const priceEl   = document.getElementById('heroPrice');
    const linkEl    = document.getElementById('heroLink');
    const curEl     = document.getElementById('heroCurrent');

    function syncSlideText(realIdx) {
        const s = slides[realIdx] || slides[0];
        eyebrowEl.textContent = s.eyebrow;
        titleEl.textContent   = s.title;
        descEl.textContent    = s.description;
        priceEl.textContent   = s.price;
        linkEl.href           = s.url;
        curEl.textContent     = String(realIdx + 1).padStart(2, '0');
    }

    const heroSwiper = new Swiper('.hero-swiper', {
        loop: slides.length > 1,
        speed: 450,
        grabCursor: true,
        navigation: {
            nextEl: '#heroNext',
            prevEl: '#heroPrev',
        },
        on: {
            slideChange: function () {
                syncSlideText(this.realIndex);
            },
        },
    });

    if (document.querySelector('.lookbook-swiper')) {
        new Swiper('.lookbook-swiper', {
            slidesPerView: 2.15,
            spaceBetween: 12,
            grabCursor: true,
            breakpoints: {
                576: { slidesPerView: 3, spaceBetween: 14 },
                992: { slidesPerView: 5, spaceBetween: 14 },
            },
        });
    }
})();
</script>
<?= $this->endSection() ?>
