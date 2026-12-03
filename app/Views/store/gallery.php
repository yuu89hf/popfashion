<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="tpl-container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-2">
        <div>
            <h2 class="title-bg">LOOKBOOK</h2>
            <h1 class="title-main mb-0">GALLERY ARCHIVE</h1>
        </div>
        <button type="button" class="btn-line" data-bs-toggle="dialog" data-bs-target="#gallerySizeChartModal">
            View Size Chart (S–2XL) &nbsp; &rarr;
        </button>
    </div>
    <p class="desc-text mb-4">
        Seluruh 14 dokumentasi foto produk dari berbagai sudut (depan, belakang, detail balaclava, dan flatlay). Klik foto untuk pinch-to-zoom dan swipe antar foto via GLightbox.
    </p>

    <div class="gallery-grid" style="grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 18px;">
        <?php foreach ($lookbook as $item): ?>
            <?php $imgUrl = product_image_url($item['image']); ?>
            <div class="border bg-white d-flex flex-column">
                <a href="<?= esc($imgUrl) ?>"
                   class="glightbox gallery-item w-100 d-block"
                   style="aspect-ratio: 4/5;"
                   data-gallery="pop-lookbook"
                   data-glightbox="title: <?= esc($item['product_name']) ?>; description: <?= esc($item['category_name'] . ' · ' . $item['angle'] . ' · ' . format_rupiah($item['price'])) ?>">
                    <img src="<?= esc($imgUrl) ?>" alt="<?= esc($item['product_name']) ?>">
                </a>
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="ticket-date mb-1"><?= esc($item['angle']) ?></div>
                    <a href="<?= site_url('products/' . $item['product_slug']) ?>" class="text-decoration-none text-dark fw-semibold small mb-1">
                        <?= esc($item['product_name']) ?>
                    </a>
                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2">
                        <span class="small fw-bold" style="color: var(--pf-accent);"><?= format_rupiah($item['price']) ?></span>
                        <a href="<?= site_url('products/' . $item['product_slug']) ?>" class="small text-dark fw-semibold text-decoration-none">Beli &rarr;</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Size Chart Dialog (Bootstrap 6) -->
<dialog class="dialog dialog-lg" id="gallerySizeChartModal" aria-labelledby="gallerySizeChartLabel">
    <div class="dialog-header bg-dark text-white">
        <h5 class="dialog-title text-uppercase" style="font-size: 13px; letter-spacing: 2px;" id="gallerySizeChartLabel">Pop Fashion — Size Guide (S – 2XL)</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="dialog" aria-label="Close"></button>
    </div>
    <div class="dialog-body text-center p-4">
        <img src="<?= product_image_url('pop-fashion-size-chart.webp') ?>" alt="Size Chart Pop Fashion" class="img-fluid border">
    </div>
</dialog>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof GLightbox !== 'undefined') {
        GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
            zoomable: true
        });
    }
});
</script>
<?= $this->endSection() ?>
