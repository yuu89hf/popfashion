<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="tpl-container">
    <!-- About Split Layout (matching web-template/about.html) -->
    <div class="split-layout">
        <div class="split-left" style="display: grid; grid-template-columns: 1fr; gap: 16px;">
            <img src="<?= product_image_url('orbit-star-zip-hoodie-ash-grey-back.webp') ?>" alt="Pop Fashion Craftsmanship 1" style="height: 240px; width: 100%; object-fit: cover;">
            <img src="<?= product_image_url('orbit-star-balaclava-hoodie-dusty-rose-back.webp') ?>" alt="Pop Fashion Craftsmanship 2" style="height: 240px; width: 100%; object-fit: cover;">
        </div>
        <div class="split-right">
            <h2 class="title-bg">ABOUT</h2>
            <h1 class="title-main">POP FASHION</h1>
            <p class="desc-text">
                Pop Fashion lahir dari semangat merancang streetwear yang tidak sekadar mengikuti tren, tetapi mengutamakan proporsi, material heavyweight cotton fleece 400–440 GSM, dan detail konstruksi yang fungsional. Mulai dari potongan boxy unisex, resleting dua arah, hingga fitur balaclava terintegrasi, setiap potong pakaian dibuat untuk kenyamanan maksimal sehari-hari.
            </p>
            <a href="<?= site_url('products') ?>" class="btn-line">Explore Catalog &nbsp; &rarr;</a>
        </div>
    </div>

    <div class="section-gray">
        <h2 class="title-bg" style="font-size: 32px; margin-bottom: 30px;">Standar Kualitas Kami</h2>
        <div class="grid-2">
            <div class="core-value-item">
                <h2>1</h2>
                <h4>Material &amp; Jahitan Presisi</h4>
                <p>Menggunakan cotton fleece berdensitas tinggi dengan rib elastis anti-melar dan ukuran standar S hingga 2XL yang konsisten.</p>
            </div>
            <div class="core-value-item">
                <h2>2</h2>
                <h4>Pengalaman Belanja Transparan</h4>
                <p>Stok terverifikasi otomatis di database, pilihan pengiriman fleksibel, serta bukti transaksi dan pelacakan status pesanan real-time.</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
