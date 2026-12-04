<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();
        $orderModel    = new OrderModel();
        $userModel     = new UserModel();

        $revenueRow = $orderModel->selectSum('total_amount', 'revenue')
            ->where('order_status !=', 'cancelled')
            ->first();

        $lowStockProducts = $productModel->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.stock <=', 10)
            ->orderBy('products.stock', 'ASC')
            ->findAll(6);

        return view('admin/dashboard', $this->sharedViewData([
            'title'            => 'Dashboard Admin - Pop Fashion Console',
            'activeMenu'       => 'dashboard',
            'totalProducts'    => $productModel->countAllResults(),
            'totalCategories'  => $categoryModel->countAllResults(),
            'totalCustomers'   => $userModel->where('role', 'customer')->countAllResults(),
            'totalOrders'      => $orderModel->countAllResults(),
            'pendingOrders'    => $orderModel->where('order_status', 'pending')->countAllResults(),
            'totalRevenue'     => (int) ($revenueRow['revenue'] ?? 0),
            'recentOrders'     => array_slice($orderModel->getAllWithCustomer(), 0, 6),
            'lowStockProducts' => $lowStockProducts,
        ]));
    }
}
