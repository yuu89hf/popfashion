<?php if (! empty($htmxMessage)): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-0 border mb-3" role="alert">
        <?= esc($htmxMessage) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (! empty($htmxError)): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-0 border mb-3" role="alert">
        <?= esc($htmxError) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (! empty($isHtmx)): ?>
    <a href="<?= site_url('cart') ?>" id="navCartLink" hx-swap-oob="true" class="nav-link-tpl active">
        Cart<?= ($cartCount ?? 0) > 0 ? ' (' . (int) $cartCount . ')' : '' ?>
    </a>
    <a href="<?= site_url('cart') ?>" id="mobileCartLink" hx-swap-oob="true" class="btn-logout-solid">
        Cart<?= ($cartCount ?? 0) > 0 ? ' (' . (int) $cartCount . ')' : '' ?>
    </a>
<?php endif; ?>

<?php if (empty($items)): ?>
    <div class="pf-card p-5 text-center">
        <h4 class="fw-bold mb-2">Keranjangmu masih kosong</h4>
        <p class="text-muted mb-4">Yuk pilih hoodie dan streetwear favoritmu dari katalog Pop Fashion.</p>
        <a href="<?= site_url('products') ?>" class="btn btn-pf-teal px-4">Mulai Belanja</a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-12 lg:col-8">
            <div class="pf-card">
                <table class="table align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th class="ps-3 md:ps-4">Produk</th>
                            <th class="d-none md:d-table-cell">Harga</th>
                            <th class="d-none md:d-table-cell" style="width: 175px;">Jumlah</th>
                            <th class="text-end d-none sm:d-table-cell">Subtotal</th>
                            <th class="pe-3 md:pe-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <?php $qty = (int) $item['quantity']; ?>
                            <tr>
                                <td class="ps-2 md:ps-4" style="padding-left: 12px;">
                                    <div class="d-flex align-items-start md:align-items-center gap-2">
                                        <img src="<?= product_image_url($item['image']) ?>" alt="<?= esc($item['name']) ?>" class="border object-fit-cover flex-shrink-0" style="width: 52px; height: 65px;">
                                        <div class="min-w-0">
                                            <a href="<?= site_url('products/' . $item['slug']) ?>" class="fw-semibold text-dark text-decoration-none d-block small">
                                                <?= esc($item['name']) ?>
                                            </a>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                                <span class="pf-badge pf-badge-muted">Size <?= esc($item['size']) ?></span>
                                                <span class="md:d-none small fw-semibold pf-price" style="color: var(--pf-accent);"><?= format_rupiah($item['unit_price']) ?></span>
                                            </div>

                                            <!-- Mobile Qty Controls -->
                                            <form action="<?= site_url('cart/update/' . $item['id']) ?>"
                                                  method="post"
                                                  class="d-flex md:d-none align-items-center gap-1 mt-2"
                                                  hx-post="<?= site_url('cart/update/' . $item['id']) ?>"
                                                  hx-target="#cartContainer"
                                                  hx-swap="innerHTML">
                                                <?= csrf_field() ?>
                                                <button type="submit" name="quantity" value="<?= max(0, $qty - 1) ?>" class="btn btn-sm btn-outline-dark rounded-0 px-2" style="min-height: 36px; min-width: 34px;">&minus;</button>
                                                <span class="px-2 small fw-bold pf-tabular"><?= $qty ?></span>
                                                <button type="submit" name="quantity" value="<?= min((int) $item['stock'], $qty + 1) ?>" class="btn btn-sm btn-outline-dark rounded-0 px-2" style="min-height: 36px; min-width: 34px;">+</button>
                                                <span class="ms-2 small fw-bold pf-price sm:d-none"><?= format_rupiah($item['line_total']) ?></span>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                                <td class="pf-price small d-none md:d-table-cell"><?= format_rupiah($item['unit_price']) ?></td>
                                <td class="d-none md:d-table-cell">
                                    <form action="<?= site_url('cart/update/' . $item['id']) ?>"
                                          method="post"
                                          class="d-flex align-items-center gap-1"
                                          hx-post="<?= site_url('cart/update/' . $item['id']) ?>"
                                          hx-target="#cartContainer"
                                          hx-swap="innerHTML">
                                        <?= csrf_field() ?>
                                        <button type="submit" name="quantity" value="<?= max(0, $qty - 1) ?>" class="btn btn-sm btn-outline-dark rounded-0 px-2" title="Kurangi">&minus;</button>
                                        <input type="number" name="quantity" value="<?= $qty ?>" min="1" max="<?= max(1, (int) $item['stock']) ?>" data-unit-price="<?= (int) $item['unit_price'] ?>" class="form-control form-control-sm text-center pf-tabular cart-qty-input" style="width: 54px;">
                                        <button type="submit" name="quantity" value="<?= min((int) $item['stock'], $qty + 1) ?>" class="btn btn-sm btn-outline-dark rounded-0 px-2" title="Tambah">+</button>
                                        <button type="submit" class="btn btn-sm btn-outline-dark rounded-0">Ubah</button>
                                    </form>
                                </td>
                                <td class="text-end fw-semibold pf-price cart-row-total d-none sm:d-table-cell"><?= format_rupiah($item['line_total']) ?></td>
                                <td class="pe-3 md:pe-4 text-end" style="width: 1%;">
                                    <form action="<?= site_url('cart/remove/' . $item['id']) ?>"
                                          method="post"
                                          hx-post="<?= site_url('cart/remove/' . $item['id']) ?>"
                                          hx-target="#cartContainer"
                                          hx-swap="innerHTML">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-0" style="min-height: 36px;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-12 lg:col-4">
            <div class="pf-card p-4">
                <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>

                <?php if ($subtotal >= $freeShippingThreshold): ?>
                    <div class="alert alert-success py-2 small mb-3 rounded-0">
                        Kamu dapat <strong>Gratis Ongkir Reguler</strong>!
                    </div>
                <?php else: ?>
                    <div class="alert alert-light border py-2 small mb-3 rounded-0">
                        Tambah <strong><?= format_rupiah($freeShippingThreshold - $subtotal) ?></strong> lagi untuk Gratis Ongkir Reguler.
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal Produk</span>
                    <span id="cartSubtotalDisplay" class="fw-bold pf-price"><?= format_rupiah($subtotal) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3 small text-muted">
                    <span>Biaya Pengiriman</span>
                    <span>Dihitung saat checkout</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold">Estimasi Total</span>
                    <span id="cartGrandDisplay" class="fs-5 fw-bold pf-price"><?= format_rupiah($subtotal) ?></span>
                </div>

                <a href="<?= site_url('checkout') ?>" class="btn btn-pf-teal w-100 py-2">Lanjut ke Checkout &rarr;</a>
            </div>
        </div>
    </div>
<?php endif; ?>
