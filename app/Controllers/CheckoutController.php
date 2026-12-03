<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use App\Models\UserModel;
use App\Services\CheckoutService;
use App\Services\PricingService;
use CodeIgniter\HTTP\RedirectResponse;
use RuntimeException;

class CheckoutController extends BaseController
{
    public function index(): string|RedirectResponse
    {
        $userId    = (int) session()->get('user_id');
        $cartModel = new CartItemModel();
        $items     = $cartModel->getUserCart($userId);

        if (empty($items)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja kosong. Tambahkan produk terlebih dahulu.');
        }

        $subtotal = 0;
        foreach ($items as &$item) {
            $item['unit_price'] = PricingService::unitPriceForSize((int) $item['price'], (string) $item['size']);
            $item['line_total'] = $item['unit_price'] * (int) $item['quantity'];
            $subtotal += $item['line_total'];
        }
        unset($item);

        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        return view('store/checkout', $this->sharedViewData([
            'title'                 => 'Checkout — Pop Fashion',
            'items'                 => $items,
            'subtotal'              => $subtotal,
            'user'                  => $user,
            'shippingMethods'       => CheckoutService::SHIPPING_METHODS,
            'paymentMethods'        => CheckoutService::PAYMENT_METHODS,
            'freeShippingThreshold' => CheckoutService::FREE_SHIPPING_THRESHOLD,
        ]));
    }

    public function process(): RedirectResponse
    {
        $rules = [
            'recipient_name'   => 'required|min_length[3]|max_length[120]',
            'recipient_phone'  => 'required|min_length[8]|max_length[30]',
            'shipping_address' => 'required|min_length[10]',
            'shipping_method'  => 'required',
            'payment_method'   => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $service   = new CheckoutService();
            $orderCode = $service->placeOrder((int) session()->get('user_id'), $this->request->getPost());

            return redirect()->to('/orders/' . $orderCode)
                ->with('success', 'Pesanan ' . $orderCode . ' berhasil dibuat! Silakan selesaikan pembayaran.');
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}
