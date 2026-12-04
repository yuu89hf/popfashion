<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class CustomerController extends BaseController
{
    public function index(): string
    {
        $userModel = new UserModel();

        return view('admin/customers/index', $this->sharedViewData([
            'title'      => 'Data Pelanggan - Pop Fashion Console',
            'activeMenu' => 'customers',
            'customers'  => $userModel->getCustomersWithOrderStats(),
        ]));
    }
}
