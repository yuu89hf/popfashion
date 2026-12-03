<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="tpl-container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-2">
        <div>
            <h2 class="title-bg">LOOKBOOK</h2>
            <h1 class="title-main mb-0">GALLERY ARCHIVE</h1>
        </div>
        <button type="button" class="btn-line" data-bs-toggle="modal" data-bs-target="#gallerySizeChartModal">
            View Size Chart (S–2XL) &nbsp; &rarr;
        </button>
    </div>
    <p class="desc-text mb-4">
        Seluruh 14 dokumentasi foto produk dari berbagai sudut (depan, belakang, detail balaclava, dan flatlay). Klik foto mana saja untuk memperbesar atau langsung menuju halaman pembelian produk.
    </p>

    <div class="gallery-grid" style="grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 18px;">
        <?php foreach ($lookbook as $item): ?>
            <div class="border bg-white d-flex flex-column">
                <button type="button"
                        class="btn p-0 border-0 rounded-0 gallery-item w-100"
                        style="aspect-ratio: 4/5;"
                        data-bs-toggle="modal"
                        data-bs-target="#lookbookLightbox"
                        data-img="<?= esc(product_image_url($item['image'])) ?>"
                        data-title="<?= esc($item['product_name']) ?>"
                        data-meta="<?= esc($item['category_name'] . ' · ' . $item['angle'] . ' · ' . format_rupiah($item['price'])) ?>"
                        data-url="<?= esc(site_url('products/' . $item['product_slug'])) ?>">
                    <img src="<?= product_image_url($item['image']) ?>" alt="<?= esc($item['product_name']) ?>">
                </button>
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="ticket-date mb-1"><?= esc($item['angle']) ?></div>
                    <a href="<?= site_url('products/' . $item['product_slug']) ?>" class="text-decoration-none text-dark fw-semibold small mb-1">
                        <?= esc($item['product_name']) ?>
                    </a>
                    <div class="small fw-bold mt-auto" style="color: var(--pf-accent);"><?= format_rupiah($item['price']) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Lookbook Lightbox Modal -->
<div class="modal fade" id="lookbookLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-0 border-0 shadow">
            <div class="modal-header bg-dark text-white rounded-0">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="lbTitle">Lookbook</h6>
                    <div class="small text-white-50" id="lbMeta"></div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 text-center bg-light">
                <img id="lbImg" src="" alt="Preview" class="img-fluid" style="max-height: 70vh; object-fit: contain;">
            </div>
            <div class="modal-footer justify-content-between rounded-0">
                <button type="button" class="btn-logout" data-bs-dismiss="modal">Tutup</button>
                <a id="lbLink" href="#" class="btn-dark-tpl" style="padding: 10px 24px;">Lihat &amp; Beli Produk &rarr;</a>
            </div>
        </div>
    </div>
</div>

<!-- Size Chart Modal -->
<div class="modal fade" id="gallerySizeChartModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-0 border-0 shadow">
            <div class="modal-header bg-dark text-white rounded-0">
                <h5 class="modal-title text-uppercase" style="font-size: 13px; letter-spacing: 2px;">Pop Fashion — Size Guide (S – 2XL)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <img src="<?= product_image_url('pop-fashion-size-chart.webp') ?>" alt="Size Chart Pop Fashion" class="img-fluid border">
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('lookbookLightbox').addEventListener('show.bs.modal', function (event) {
    const btn = event.relatedTarget;
    if (!btn) return;
    document.getElementById('lbImg').src = btn.getAttribute('data-img');
    document.getElementById('lbTitle').textContent = btn.getAttribute('data-title');
    document.getElementById('lbMeta').textContent = btn.getAttribute('data-meta');
    document.getElementById('lbLink').href = btn.getAttribute('data-url');
});
</script>
<?= $this->endSection() ?>
