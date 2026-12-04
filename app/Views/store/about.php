<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="tpl-container">
    <!-- About Split Layout (matching web-template/about.html) -->
    <div class="split-layout">
        <div class="split-left" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <img src="<?= product_image_url('orbit-star-zip-hoodie-ash-grey-back.webp') ?>" alt="Pop Fashion Craftsmanship 1" style="aspect-ratio: 4 / 5; width: 100%; object-fit: cover;">
            <img src="<?= product_image_url('orbit-star-balaclava-hoodie-dusty-rose-back.webp') ?>" alt="Pop Fashion Craftsmanship 2" style="aspect-ratio: 4 / 5; width: 100%; object-fit: cover;">
        </div>
        <div class="split-right">
            <h2 class="title-bg">ABOUT</h2>
            <h1 class="title-main">POP FASHION</h1>
            <p class="desc-text">
                Pop Fashion adalah toko hoodie online yang mengutamakan kenyamanan dan model simpel untuk dipakai sehari-hari. Mulai dari hoodie resleting sampai model polos.
            </p>
            <a href="<?= site_url('products') ?>" class="btn-line">Explore Catalog &nbsp; &rarr;</a>
        </div>
    </div>

    <div class="section-gray">
        <h2 class="title-bg" style="font-size: 32px; margin-bottom: 30px;">Cara Kerja &amp; Keunggulan</h2>
        <div class="grid-2">
            <div class="core-value-item">
                <h2>1</h2>
                <h4>Bahan Nyaman &amp; Ukuran Jelas</h4>
                <p>Hoodie berbahan katun lembut, tersedia dari ukuran S sampai 2XL.</p>
            </div>
            <div class="core-value-item">
                <h2>2</h2>
                <h4>Belanja Praktis &amp; Aman</h4>
                <p>Stok selalu sesuai ketersediaan, pilihan kirim fleksibel, dan nota pesanan langsung tersedia setelah checkout.</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
