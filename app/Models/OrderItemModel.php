<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'order_items';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'order_id',
        'product_id',
        'product_name',
        'size',
        'unit_price',
        'quantity',
        'line_total',
        'created_at',
    ];

    public function getByOrderId(int $orderId): array
    {
        return $this->select('order_items.*, products.image, products.slug')
            ->join('products', 'products.id = order_items.product_id', 'left')
            ->where('order_items.order_id', $orderId)
            ->findAll();
    }
}
