<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class OrderController extends BaseController
{
    public function index(): string
    {
        $orderModel = new OrderModel();
        $status     = $this->request->getGet('status');

        return view('admin/orders/index', $this->sharedViewData([
            'title'        => 'Kelola Pesanan — Pop Fashion Console',
            'activeMenu'   => 'orders',
            'orders'       => $orderModel->getAllWithCustomer($status ?: null),
            'activeStatus' => (string) ($status ?? ''),
            'statusList'   => OrderModel::ORDER_STATUSES,
        ]));
    }

    public function show(string $orderCode): string
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->findByCodeWithCustomer($orderCode);

        if (! $order) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        $orderItemModel = new OrderItemModel();

        return view('admin/orders/detail', $this->sharedViewData([
            'title'           => 'Pesanan ' . $order['order_code'] . ' — Pop Fashion Console',
            'activeMenu'      => 'orders',
            'order'           => $order,
            'items'           => $orderItemModel->getByOrderId((int) $order['id']),
            'orderStatuses'   => OrderModel::ORDER_STATUSES,
            'paymentStatuses' => OrderModel::PAYMENT_STATUSES,
        ]));
    }

    public function updateStatus(string $orderCode): RedirectResponse
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->where('order_code', $orderCode)->first();

        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $newOrderStatus   = (string) $this->request->getPost('order_status');
        $newPaymentStatus = (string) $this->request->getPost('payment_status');

        if (! isset(OrderModel::ORDER_STATUSES[$newOrderStatus]) || ! isset(OrderModel::PAYMENT_STATUSES[$newPaymentStatus])) {
            return redirect()->back()->with('error', 'Status pesanan atau pembayaran tidak valid.');
        }

        $updateData = [
            'order_status'   => $newOrderStatus,
            'payment_status' => $newPaymentStatus,
        ];

        if ($newPaymentStatus === 'paid' && empty($order['paid_at'])) {
            $updateData['paid_at'] = date('Y-m-d H:i:s');
        }

        $orderModel->update((int) $order['id'], $updateData);

        return redirect()->to('/admin/orders/' . $orderCode)
            ->with('success', 'Status pesanan ' . $orderCode . ' berhasil diperbarui.');
    }
}
