<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use App\Models\ProductModel;
use App\Services\CheckoutService;
use App\Services\PricingService;
use CodeIgniter\HTTP\RedirectResponse;

class CartController extends BaseController
{
    public function index(): string
    {
        return view('store/cart', $this->buildCartViewData((int) session()->get('user_id')));
    }

    public function add(): RedirectResponse
    {
        $userId    = (int) session()->get('user_id');
        $productId = (int) $this->request->getPost('product_id');
        $size      = strtoupper(trim((string) ($this->request->getPost('size') ?: 'L')));
        $quantity  = max(1, (int) ($this->request->getPost('quantity') ?: 1));

        $productModel = new ProductModel();
        $product      = $productModel->find($productId);

        if (! $product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        if ((int) $product['stock'] <= 0) {
            return redirect()->back()->with('error', 'Stok produk ini sedang habis.');
        }

        $allowedSizes = array_filter(array_map('trim', explode(',', strtoupper((string) ($product['sizes'] ?: 'S,M,L,XL,2XL')))));
        if (! in_array($size, $allowedSizes, true)) {
            return redirect()->back()->with('error', 'Ukuran yang dipilih tidak tersedia untuk produk ini.');
        }

        $cartModel = new CartItemModel();
        $existing  = $cartModel->where([
            'user_id'    => $userId,
            'product_id' => $productId,
            'size'       => $size,
        ])->first();

        $newQty = $existing ? ((int) $existing['quantity'] + $quantity) : $quantity;
        if ($newQty > (int) $product['stock']) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok tersedia (' . $product['stock'] . ' pcs).');
        }

        if ($existing) {
            $cartModel->update((int) $existing['id'], ['quantity' => $newQty]);
        } else {
            $cartModel->insert([
                'user_id'    => $userId,
                'product_id' => $productId,
                'size'       => $size,
                'quantity'   => $newQty,
            ]);
        }

        return redirect()->to('/cart')->with('success', $product['name'] . ' (Size ' . $size . ') ditambahkan ke keranjang.');
    }

    public function update(int $cartItemId): string|RedirectResponse
    {
        $userId    = (int) session()->get('user_id');
        $cartModel = new CartItemModel();
        $item      = $cartModel->where(['id' => $cartItemId, 'user_id' => $userId])->first();
        $isHtmx    = $this->request->hasHeader('HX-Request');

        if (! $item) {
            if ($isHtmx) {
                return view('store/partials/cart_content', $this->buildCartViewData($userId, null, 'Item keranjang tidak ditemukan.', true));
            }

            return redirect()->to('/cart')->with('error', 'Item keranjang tidak ditemukan.');
        }

        $quantity = (int) $this->request->getPost('quantity');
        if ($quantity <= 0) {
            $cartModel->delete($cartItemId);
            if ($isHtmx) {
                return view('store/partials/cart_content', $this->buildCartViewData($userId, 'Item dihapus dari keranjang.', null, true));
            }

            return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang.');
        }

        $productModel = new ProductModel();
        $product      = $productModel->find((int) $item['product_id']);
        if (! $product || $quantity > (int) $product['stock']) {
            $errMsg = 'Stok maksimal untuk produk ini adalah ' . ($product['stock'] ?? 0) . ' pcs.';
            if ($isHtmx) {
                return view('store/partials/cart_content', $this->buildCartViewData($userId, null, $errMsg, true));
            }

            return redirect()->to('/cart')->with('error', $errMsg);
        }

        $cartModel->update($cartItemId, ['quantity' => $quantity]);

        if ($isHtmx) {
            return view('store/partials/cart_content', $this->buildCartViewData($userId, 'Jumlah produk berhasil diperbarui.', null, true));
        }

        return redirect()->to('/cart')->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function remove(int $cartItemId): string|RedirectResponse
    {
        $userId    = (int) session()->get('user_id');
        $cartModel = new CartItemModel();
        $cartModel->where(['id' => $cartItemId, 'user_id' => $userId])->delete();

        if ($this->request->hasHeader('HX-Request')) {
            return view('store/partials/cart_content', $this->buildCartViewData($userId, 'Produk dihapus dari keranjang.', null, true));
        }

        return redirect()->to('/cart')->with('success', 'Produk dihapus dari keranjang.');
    }

    private function buildCartViewData(int $userId, ?string $htmxMessage = null, ?string $htmxError = null, bool $isHtmx = false): array
    {
        $cartModel = new CartItemModel();
        $items     = $cartModel->getUserCart($userId);

        $subtotal = 0;
        foreach ($items as &$item) {
            $item['unit_price'] = PricingService::unitPriceForSize((int) $item['price'], (string) $item['size']);
            $item['line_total'] = $item['unit_price'] * (int) $item['quantity'];
            $subtotal += $item['line_total'];
        }
        unset($item);

        return $this->sharedViewData([
            'title'                 => 'Keranjang Belanja - Pop Fashion',
            'items'                 => $items,
            'subtotal'              => $subtotal,
            'freeShippingThreshold' => CheckoutService::FREE_SHIPPING_THRESHOLD,
            'htmxMessage'           => $htmxMessage,
            'htmxError'             => $htmxError,
            'isHtmx'                => $isHtmx,
        ]);
    }
}
