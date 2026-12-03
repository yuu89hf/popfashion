<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div class="tpl-container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h2 class="title-bg" style="font-size: 28px;">SHOPPING</h2>
            <h1 class="title-main mb-0" style="font-size: 38px;">CART</h1>
        </div>
        <a href="<?= site_url('products') ?>" class="btn-line">&larr; Lanjut Belanja</a>
    </div>

    <div id="cartContainer">
        <?= view('store/partials/cart_content', [
            'items'                 => $items,
            'subtotal'              => $subtotal,
            'freeShippingThreshold' => $freeShippingThreshold,
            'cartCount'             => $cartCount ?? 0,
        ]) ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    function formatRp(num) {
        return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function bindCartInputs() {
        const inputs = document.querySelectorAll('.cart-qty-input');
        if (!inputs.length) return;

        function recalcCart() {
            let sum = 0;
            inputs.forEach(function (inp) {
                const unit = parseInt(inp.dataset.unitPrice || '0', 10);
                const qty  = Math.max(1, parseInt(inp.value || '1', 10) || 1);
                const line = unit * qty;
                sum += line;
                const row = inp.closest('tr');
                if (row) {
                    const cell = row.querySelector('.cart-row-total');
                    if (cell) cell.textContent = formatRp(line);
                }
            });
            const subEl   = document.getElementById('cartSubtotalDisplay');
            const grandEl = document.getElementById('cartGrandDisplay');
            if (subEl) subEl.textContent = formatRp(sum);
            if (grandEl) grandEl.textContent = formatRp(sum);
        }

        inputs.forEach(inp => inp.addEventListener('input', recalcCart));
    }

    bindCartInputs();
    document.body.addEventListener('htmx:afterSwap', bindCartInputs);
})();
</script>
<?= $this->endSection() ?>
