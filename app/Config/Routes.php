<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public Storefront
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('gallery', 'Home::gallery');
$routes->get('products', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::show/$1');

// Customer Authentication
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::register');
$routes->post('logout', 'AuthController::logout');

// Admin Authentication
$routes->get('admin/login', 'AuthController::adminLoginForm');
$routes->post('admin/login', 'AuthController::adminLogin');

// Protected Customer Routes
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    // Cart
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/update/(:num)', 'CartController::update/$1');
    $routes->post('cart/remove/(:num)', 'CartController::remove/$1');

    // Checkout & Orders
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout', 'CheckoutController::process');
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:segment)', 'OrderController::show/$1');
    $routes->post('orders/(:segment)/pay', 'OrderController::simulatePay/$1');
});

// Protected Admin Routes
$routes->group('admin', ['filter' => 'admin'], static function (RouteCollection $routes) {
    $routes->get('/', 'Admin\DashboardController::index');
    $routes->get('dashboard', 'Admin\DashboardController::index');

    // Products CRUD & Stock
    $routes->get('products', 'Admin\ProductController::index');
    $routes->get('products/create', 'Admin\ProductController::create');
    $routes->post('products', 'Admin\ProductController::store');
    $routes->get('products/(:num)/edit', 'Admin\ProductController::edit/$1');
    $routes->post('products/(:num)/update', 'Admin\ProductController::update/$1');
    $routes->post('products/(:num)/stock', 'Admin\ProductController::updateStock/$1');
    $routes->post('products/(:num)/delete', 'Admin\ProductController::delete/$1');

    // Categories CRUD
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->post('categories', 'Admin\CategoryController::store');
    $routes->post('categories/(:num)/update', 'Admin\CategoryController::update/$1');
    $routes->post('categories/(:num)/delete', 'Admin\CategoryController::delete/$1');

    // Customers
    $routes->get('customers', 'Admin\CustomerController::index');

    // Orders & Status Update
    $routes->get('orders', 'Admin\OrderController::index');
    $routes->get('orders/(:segment)', 'Admin\OrderController::show/$1');
    $routes->post('orders/(:segment)/status', 'Admin\OrderController::updateStatus/$1');

    // Sales Report
    $routes->get('reports', 'Admin\ReportController::index');
    $routes->get('reports/export', 'Admin\ReportController::exportCsv');

    // Admin Activity Logs
    $routes->get('logs', 'Admin\LogController::index');
});
