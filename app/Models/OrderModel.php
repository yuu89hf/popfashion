<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'order_code',
        'user_id',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'shipping_method',
        'shipping_cost',
        'payment_method',
        'payment_status',
        'order_status',
        'subtotal',
        'total_amount',
        'notes',
        'paid_at',
    ];

    public const ORDER_STATUSES = [
        'pending'    => 'Menunggu',
        'processing' => 'Diproses',
        'shipped'    => 'Dikirim',
        'completed'  => 'Selesai',
        'cancelled'  => 'Dibatalkan',
    ];

    public const PAYMENT_STATUSES = [
        'unpaid' => 'Belum Dibayar',
        'paid'   => 'Lunas',
    ];

    public function getAllWithCustomer(?string $status = null): array
    {
        $builder = $this->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->orderBy('orders.created_at', 'DESC');

        if ($status !== null && isset(self::ORDER_STATUSES[$status])) {
            $builder->where('orders.order_status', $status);
        }

        return $builder->findAll();
    }

    public function findByCodeWithCustomer(string $orderCode): ?array
    {
        return $this->select('orders.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('orders.order_code', $orderCode)
            ->first();
    }
}
