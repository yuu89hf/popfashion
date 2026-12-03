<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="tpl-container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h2 class="title-bg">AVAILABLE</h2>
            <h1 class="title-main mb-0">ALL PRODUCTS</h1>
        </div>

        <form action="<?= site_url('products') ?>"
              method="get"
              class="d-flex align-items-center gap-2 w-100"
              style="max-width: 360px;"
              hx-get="<?= site_url('products') ?>"
              hx-target="#catalogResults"
              hx-push-url="true"
              hx-indicator="#catalogLoader">
            <?php if ($activeCategory !== ''): ?>
                <input type="hidden" name="category" value="<?= esc($activeCategory) ?>">
            <?php endif; ?>
            <input type="search"
                   name="q"
                   value="<?= esc($activeSearch) ?>"
                   class="form-control"
                   placeholder="Cari hoodie, SKU..."
                   hx-get="<?= site_url('products') ?>"
                   hx-trigger="keyup changed delay:300ms, search"
                   hx-include="closest form"
                   hx-target="#catalogResults"
                   hx-push-url="true"
                   hx-indicator="#catalogLoader">
            <button type="submit" class="btn-dark-tpl" style="padding: 10px 20px;">Cari</button>
            <span id="catalogLoader" class="spinner-border spinner-border-sm text-dark htmx-indicator" role="status" aria-hidden="true"></span>
        </form>
    </div>

    <div id="catalogResults">
        <?= view('store/partials/product_grid', [
            'products'       => $products,
            'categories'     => $categories,
            'activeSearch'   => $activeSearch,
            'activeCategory' => $activeCategory,
            'activeSort'     => $activeSort,
        ]) ?>
    </div>
</div>

<?= $this->endSection() ?>
