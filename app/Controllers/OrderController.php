<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class OrderController extends BaseController
{
    public function index(): string
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $orders     = $orderModel->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('store/orders', $this->sharedViewData([
            'title'  => 'Riwayat Transaksi & Pesanan - Pop Fashion',
            'orders' => $orders,
        ]));
    }

    public function show(string $orderCode): string
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->findByCodeWithCustomer($orderCode);

        if (! $order || ((int) $order['user_id'] !== $userId && session()->get('user_role') !== 'admin')) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();
        $items          = $orderItemModel->getByOrderId((int) $order['id']);

        return view('store/order_detail', $this->sharedViewData([
            'title' => 'Invoice ' . $order['order_code'] . ' - Pop Fashion',
            'order' => $order,
            'items' => $items,
        ]));
    }

    public function simulatePay(string $orderCode): RedirectResponse
    {
        $userId     = (int) session()->get('user_id');
        $orderModel = new OrderModel();
        $order      = $orderModel->where([
            'order_code' => $orderCode,
            'user_id'    => $userId,
        ])->first();

        if (! $order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if (in_array($order['order_status'], ['cancelled', 'completed'], true)) {
            return redirect()->to('/orders/' . $orderCode)
                ->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak dapat dibayar.');
        }

        if (str_contains(strtolower((string) $order['payment_method']), 'cod')) {
            return redirect()->to('/orders/' . $orderCode)
                ->with('error', 'Pesanan COD dibayar langsung ke kurir saat barang tiba.');
        }

        if ($order['payment_status'] === 'paid') {
            return redirect()->to('/orders/' . $orderCode)->with('success', 'Pesanan ini sudah lunas.');
        }

        $orderModel->update((int) $order['id'], [
            'payment_status' => 'paid',
            'order_status'   => $order['order_status'] === 'pending' ? 'processing' : $order['order_status'],
            'paid_at'        => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/orders/' . $orderCode)
            ->with('success', 'Pembayaran berhasil dikonfirmasi (simulasi). Pesanan kini sedang diproses!');
    }
}
