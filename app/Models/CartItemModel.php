<?php

namespace App\Models;

use CodeIgniter\Model;

class CartItemModel extends Model
{
    protected $table            = 'cart_items';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'user_id',
        'product_id',
        'size',
        'quantity',
    ];

    public function getUserCart(int $userId): array
    {
        return $this->select('cart_items.*, products.name, products.slug, products.price, products.stock, products.image, products.sku')
            ->join('products', 'products.id = cart_items.product_id', 'inner')
            ->where('cart_items.user_id', $userId)
            ->orderBy('cart_items.id', 'DESC')
            ->findAll();
    }

    public function getUserCartCount(int $userId): int
    {
        $row = $this->selectSum('quantity', 'total_qty')
            ->where('user_id', $userId)
            ->first();

        return (int) ($row['total_qty'] ?? 0);
    }
}
