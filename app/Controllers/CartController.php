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
        $userId    = (int) session()->get('user_id');
        $cartModel = new CartItemModel();
        $items     = $cartModel->getUserCart($userId);

        $subtotal = 0;
        foreach ($items as &$item) {
            $item['unit_price'] = PricingService::unitPriceForSize((int) $item['price'], (string) $item['size']);
            $item['line_total'] = $item['unit_price'] * (int) $item['quantity'];
            $subtotal += $item['line_total'];
        }
        unset($item);

        return view('store/cart', $this->sharedViewData([
            'title'                 => 'Keranjang Belanja — Pop Fashion',
            'items'                 => $items,
            'subtotal'              => $subtotal,
            'freeShippingThreshold' => CheckoutService::FREE_SHIPPING_THRESHOLD,
        ]));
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

    public function update(int $cartItemId): RedirectResponse
    {
        $userId    = (int) session()->get('user_id');
        $cartModel = new CartItemModel();
        $item      = $cartModel->where(['id' => $cartItemId, 'user_id' => $userId])->first();

        if (! $item) {
            return redirect()->to('/cart')->with('error', 'Item keranjang tidak ditemukan.');
        }

        $quantity = (int) $this->request->getPost('quantity');
        if ($quantity <= 0) {
            $cartModel->delete($cartItemId);

            return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang.');
        }

        $productModel = new ProductModel();
        $product      = $productModel->find((int) $item['product_id']);
        if (! $product || $quantity > (int) $product['stock']) {
            return redirect()->to('/cart')->with('error', 'Stok maksimal untuk produk ini adalah ' . ($product['stock'] ?? 0) . ' pcs.');
        }

        $cartModel->update($cartItemId, ['quantity' => $quantity]);

        return redirect()->to('/cart')->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function remove(int $cartItemId): RedirectResponse
    {
        $userId    = (int) session()->get('user_id');
        $cartModel = new CartItemModel();
        $cartModel->where(['id' => $cartItemId, 'user_id' => $userId])->delete();

        return redirect()->to('/cart')->with('success', 'Produk dihapus dari keranjang.');
    }
}
