<?php

namespace App\Services;

use App\Models\CartItemModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use Config\Database;
use RuntimeException;

class CheckoutService
{
    public const FREE_SHIPPING_THRESHOLD = 500000;

    /** @var array<string, array{label: string, cost: int, eta: string}> */
    public const SHIPPING_METHODS = [
        'reguler'  => ['label' => 'Reguler (2-4 hari)', 'cost' => 15000, 'eta' => '2-4 hari kerja'],
        'express'  => ['label' => 'Express (1-2 hari)', 'cost' => 30000, 'eta' => '1-2 hari kerja'],
        'sameday'  => ['label' => 'Same Day (Hari ini)', 'cost' => 45000, 'eta' => 'Estimasi tiba hari ini'],
    ];

    /** @var array<string, array{label: string, desc: string}> */
    public const PAYMENT_METHODS = [
        'bank_transfer' => [
            'label' => 'Transfer Bank (BCA / Mandiri)',
            'desc'  => 'Rekening Virtual Account otomatis — verifikasi instan (simulasi).',
        ],
        'qris' => [
            'label' => 'QRIS / E-Wallet (GoPay / OVO / DANA)',
            'desc'  => 'Scan QRIS nasional — konfirmasi pembayaran langsung.',
        ],
        'cod' => [
            'label' => 'COD (Bayar di Tempat)',
            'desc'  => 'Bayar tunai langsung ke kurir saat pesanan tiba.',
        ],
    ];

    public function calculateShippingCost(string $methodKey, int $subtotal): int
    {
        if (! isset(self::SHIPPING_METHODS[$methodKey])) {
            throw new RuntimeException('Metode pengiriman tidak valid.');
        }

        if ($subtotal >= self::FREE_SHIPPING_THRESHOLD && $methodKey === 'reguler') {
            return 0;
        }

        return self::SHIPPING_METHODS[$methodKey]['cost'];
    }

    /**
     * Atomically validates stock, creates order + items, deducts stock, and clears cart.
     *
     * @param array<string, mixed> $payload
     */
    public function placeOrder(int $userId, array $payload): string
    {
        $cartModel      = new CartItemModel();
        $productModel   = new ProductModel();
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();

        $cartItems = $cartModel->getUserCart($userId);
        if (empty($cartItems)) {
            throw new RuntimeException('Keranjang belanja masih kosong.');
        }

        $shippingKey = (string) ($payload['shipping_method'] ?? '');
        $paymentKey  = (string) ($payload['payment_method'] ?? '');

        if (! isset(self::SHIPPING_METHODS[$shippingKey])) {
            throw new RuntimeException('Pilih metode pengiriman yang valid.');
        }

        if (! isset(self::PAYMENT_METHODS[$paymentKey])) {
            throw new RuntimeException('Pilih metode pembayaran yang valid.');
        }

        $subtotal = 0;
        foreach ($cartItems as &$item) {
            if ((int) $item['quantity'] > (int) $item['stock']) {
                throw new RuntimeException(
                    'Stok produk "' . $item['name'] . '" tidak mencukupi (tersisa ' . $item['stock'] . ').'
                );
            }
            $item['unit_price'] = PricingService::unitPriceForSize((int) $item['price'], (string) $item['size']);
            $subtotal += $item['unit_price'] * (int) $item['quantity'];
        }
        unset($item);

        $shippingCost = $this->calculateShippingCost($shippingKey, $subtotal);
        $totalAmount  = $subtotal + $shippingCost;
        $orderCode    = 'PF-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $now          = date('Y-m-d H:i:s');

        $db = Database::connect();
        $db->transStart();

        $orderModel->insert([
            'order_code'       => $orderCode,
            'user_id'          => $userId,
            'recipient_name'   => trim((string) $payload['recipient_name']),
            'recipient_phone'  => trim((string) $payload['recipient_phone']),
            'shipping_address' => trim((string) $payload['shipping_address']),
            'shipping_method'  => self::SHIPPING_METHODS[$shippingKey]['label'],
            'shipping_cost'    => $shippingCost,
            'payment_method'   => self::PAYMENT_METHODS[$paymentKey]['label'],
            'payment_status'   => 'unpaid',
            'order_status'     => 'pending',
            'subtotal'         => $subtotal,
            'total_amount'     => $totalAmount,
            'notes'            => trim((string) ($payload['notes'] ?? '')),
            'paid_at'          => null,
        ]);

        $orderId = (int) $orderModel->getInsertID();

        foreach ($cartItems as $item) {
            $qty       = (int) $item['quantity'];
            $unitPrice = (int) $item['unit_price'];

            $orderItemModel->insert([
                'order_id'     => $orderId,
                'product_id'   => (int) $item['product_id'],
                'product_name' => $item['name'],
                'size'         => $item['size'],
                'unit_price'   => $unitPrice,
                'quantity'     => $qty,
                'line_total'   => $unitPrice * $qty,
                'created_at'   => $now,
            ]);

            $productModel->update((int) $item['product_id'], [
                'stock' => max(0, (int) $item['stock'] - $qty),
            ]);
        }

        $cartModel->where('user_id', $userId)->delete();

        $db->transComplete();

        if (! $db->transStatus()) {
            throw new RuntimeException('Gagal memproses transaksi. Silakan coba lagi.');
        }

        return $orderCode;
    }
}
