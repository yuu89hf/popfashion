<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Services\AdminLogService;
use CodeIgniter\HTTP\ResponseInterface;

class ReportController extends BaseController
{
    public function index(): string
    {
        $startDate    = (string) ($this->request->getGet('start') ?: '');
        $endDate      = (string) ($this->request->getGet('end') ?: '');
        $transactions = $this->fetchTransactions($startDate, $endDate);

        $totalOrders      = count($transactions);
        $paidRevenue      = 0;
        $grossRevenue     = 0;
        $shippingTotal    = 0;
        $completedOrders  = 0;
        $statusBreakdown  = [];
        $paymentBreakdown = [];

        foreach (OrderModel::ORDER_STATUSES as $key => $label) {
            $statusBreakdown[$key] = ['label' => $label, 'count' => 0];
        }

        foreach ($transactions as $trx) {
            $status = (string) $trx['order_status'];
            if (isset($statusBreakdown[$status])) {
                $statusBreakdown[$status]['count']++;
            }

            $method = (string) ($trx['payment_method'] ?: 'Lainnya');
            if (! isset($paymentBreakdown[$method])) {
                $paymentBreakdown[$method] = ['count' => 0, 'amount' => 0];
            }
            $paymentBreakdown[$method]['count']++;

            if ($status !== 'cancelled') {
                $grossRevenue  += (int) $trx['total_amount'];
                $shippingTotal += (int) $trx['shipping_cost'];
                $paymentBreakdown[$method]['amount'] += (int) $trx['total_amount'];
            }
            if ($trx['payment_status'] === 'paid' && $status !== 'cancelled') {
                $paidRevenue += (int) $trx['total_amount'];
            }
            if ($status === 'completed') {
                $completedOrders++;
            }
        }

        return view('admin/reports/index', $this->sharedViewData([
            'title'            => 'Laporan Penjualan - Pop Fashion Console',
            'activeMenu'       => 'reports',
            'transactions'     => $transactions,
            'startDate'        => $startDate,
            'endDate'          => $endDate,
            'totalOrders'      => $totalOrders,
            'paidRevenue'      => $paidRevenue,
            'grossRevenue'     => $grossRevenue,
            'shippingTotal'    => $shippingTotal,
            'completedOrders'  => $completedOrders,
            'statusBreakdown'  => $statusBreakdown,
            'paymentBreakdown' => $paymentBreakdown,
        ]));
    }

    public function exportCsv(): ResponseInterface
    {
        $startDate    = (string) ($this->request->getGet('start') ?: '');
        $endDate      = (string) ($this->request->getGet('end') ?: '');
        $transactions = $this->fetchTransactions($startDate, $endDate);

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, [
            'Kode Pesanan',
            'Tanggal',
            'Pelanggan',
            'Email',
            'Kurir',
            'Metode Pembayaran',
            'Status Pembayaran',
            'Status Pesanan',
            'Subtotal',
            'Ongkir',
            'Total Pembayaran',
        ]);

        foreach ($transactions as $trx) {
            fputcsv($handle, [
                $trx['order_code'],
                $trx['created_at'],
                $trx['recipient_name'],
                $trx['customer_email'] ?? '-',
                $trx['shipping_method'],
                $trx['payment_method'],
                $trx['payment_status'],
                $trx['order_status'],
                (int) $trx['subtotal'],
                (int) $trx['shipping_cost'],
                (int) $trx['total_amount'],
            ]);
        }

        rewind($handle);
        $csvContent = (string) stream_get_contents($handle);
        fclose($handle);

        $filename = 'pop-fashion-laporan-' . date('Ymd-His') . '.csv';

        AdminLogService::record(
            'export',
            'report',
            null,
            'Export laporan CSV (' . count($transactions) . ' transaksi)',
            ['start' => $startDate ?: '-', 'end' => $endDate ?: '-', 'total_baris' => count($transactions)]
        );

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody("\xEF\xBB\xBF" . $csvContent);
    }

    private function fetchTransactions(string $startDate, string $endDate): array
    {
        $orderModel = new OrderModel();
        $builder    = $orderModel->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->orderBy('orders.created_at', 'DESC');

        if ($startDate !== '') {
            $builder->where('orders.created_at >=', $startDate . ' 00:00:00');
        }
        if ($endDate !== '') {
            $builder->where('orders.created_at <=', $endDate . ' 23:59:59');
        }

        return $builder->findAll();
    }
}
