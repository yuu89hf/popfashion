<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $helpers = ['form', 'url', 'format'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    protected function sharedViewData(array $data = []): array
    {
        $cartCount = 0;
        if (session()->get('isLoggedIn') && session()->get('user_role') === 'customer') {
            $cartModel = new CartItemModel();
            $cartCount = $cartModel->getUserCartCount((int) session()->get('user_id'));
        }

        return array_merge([
            'cartCount' => $cartCount,
            'authUser'  => session()->get('isLoggedIn') ? [
                'id'    => (int) session()->get('user_id'),
                'name'  => (string) session()->get('user_name'),
                'email' => (string) session()->get('user_email'),
                'role'  => (string) session()->get('user_role'),
            ] : null,
        ], $data);
    }
}
