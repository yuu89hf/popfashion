<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Services\AdminLogService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Database;

class OrderController extends BaseController
{
    public function index(): string
    {
        $orderModel = new OrderModel();
        $status     = $this->request->getGet('status');

        return view('admin/orders/index', $this->sharedViewData([
            'title'        => 'Kelola Pesanan - Pop Fashion Console',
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
            'title'           => 'Pesanan ' . $order['order_code'] . ' - Pop Fashion Console',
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

        $currentOrderStatus   = (string) $order['order_status'];
        $currentPaymentStatus = (string) $order['payment_status'];

        if (in_array($currentOrderStatus, ['completed', 'cancelled'], true)) {
            return redirect()->back()->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah lagi.');
        }

        if ($currentPaymentStatus === 'paid' && $newPaymentStatus === 'unpaid') {
            return redirect()->back()->with('error', 'Status pembayaran Lunas tidak dapat dikembalikan ke Belum Dibayar.');
        }

        $statusRank = [
            'pending'    => 0,
            'processing' => 1,
            'shipped'    => 2,
            'completed'  => 3,
        ];

        if ($newOrderStatus === 'cancelled') {
            if ($currentOrderStatus === 'shipped') {
                return redirect()->back()->with('error', 'Pesanan yang sudah dikirim tidak dapat dibatalkan.');
            }
        } elseif ($statusRank[$newOrderStatus] < $statusRank[$currentOrderStatus]) {
            return redirect()->back()->with('error', 'Status pesanan tidak bisa dimundurkan ke tahap sebelumnya.');
        }

        $isCod = str_contains(strtolower((string) $order['payment_method']), 'cod');
        if ($newOrderStatus === 'completed' && $newPaymentStatus !== 'paid') {
            return redirect()->back()->with('error', 'Pesanan harus berstatus Lunas sebelum ditandai Selesai.');
        }
        if ($newOrderStatus === 'shipped' && $newPaymentStatus !== 'paid' && ! $isCod) {
            return redirect()->back()->with('error', 'Pesanan non-COD harus berstatus Lunas sebelum dikirim.');
        }

        $updateData = [
            'order_status'   => $newOrderStatus,
            'payment_status' => $newPaymentStatus,
        ];

        if ($newPaymentStatus === 'paid' && empty($order['paid_at'])) {
            $updateData['paid_at'] = date('Y-m-d H:i:s');
        }

        $db = Database::connect();
        $db->transStart();

        if ($newOrderStatus === 'cancelled') {
            $orderItemModel = new OrderItemModel();
            $productModel   = new ProductModel();
            $items          = $orderItemModel->getByOrderId((int) $order['id']);
            foreach ($items as $item) {
                $product = $productModel->find((int) $item['product_id']);
                if ($product) {
                    $productModel->update((int) $product['id'], [
                        'stock' => (int) $product['stock'] + (int) $item['quantity'],
                    ]);
                }
            }
        }

        $orderModel->update((int) $order['id'], $updateData);
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->with('error', 'Gagal memperbarui status pesanan. Silakan coba lagi.');
        }

        AdminLogService::record(
            'status',
            'order',
            $orderCode,
            'Ubah status ' . $orderCode . ' (' . $currentOrderStatus . ' -> ' . $newOrderStatus . ', bayar: ' . $currentPaymentStatus . ' -> ' . $newPaymentStatus . ')',
            [
                'sebelum' => ['pesanan' => $currentOrderStatus, 'bayar' => $currentPaymentStatus],
                'sesudah' => ['pesanan' => $newOrderStatus, 'bayar' => $newPaymentStatus],
            ]
        );

        return redirect()->to('/admin/orders/' . $orderCode)
            ->with('success', 'Status pesanan ' . $orderCode . ' berhasil diperbarui.');
    }
}
