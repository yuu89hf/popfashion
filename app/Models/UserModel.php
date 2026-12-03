<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'name',
        'email',
        'password_hash',
        'phone',
        'address',
        'role',
    ];

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', strtolower(trim($email)))->first();
    }

    public function getCustomersWithOrderStats(): array
    {
        return $this->select('users.*, COUNT(orders.id) AS total_orders, COALESCE(SUM(CASE WHEN orders.order_status != "cancelled" THEN orders.total_amount ELSE 0 END), 0) AS total_spent')
            ->join('orders', 'orders.user_id = users.id', 'left')
            ->where('users.role', 'customer')
            ->groupBy('users.id')
            ->orderBy('users.created_at', 'DESC')
            ->findAll();
    }
}
