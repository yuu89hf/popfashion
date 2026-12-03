<?php

/**
 * End-to-End & Unit Verification Suite for Pop Fashion (CodeIgniter 4 + SQLite3).
 * Run: php tests/e2e_feature_test.php
 */

declare(strict_types=1);

require __DIR__ . '/../app/Services/PricingService.php';

use App\Services\PricingService;

$rootDir   = realpath(__DIR__ . '/..');
$dbFile    = $rootDir . DIRECTORY_SEPARATOR . 'writable' . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'pop_fashion.sqlite';
$dbBackup  = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'pop_fashion_bak_' . getmypid() . '.sqlite';
$cookieJar = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'pf_test_cookies_' . getmypid() . '.txt';

$passed = 0;
$failed = 0;

function assertTrue(bool $cond, string $label): void
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
        echo "[PASS] {$label}\n";
    } else {
        $failed++;
        echo "[FAIL] {$label}\n";
    }
}

function assertEquals(mixed $expected, mixed $actual, string $label): void
{
    global $passed, $failed;
    if ($expected === $actual) {
        $passed++;
        echo "[PASS] {$label}\n";
    } else {
        $failed++;
        echo "[FAIL] {$label} (expected " . var_export($expected, true) . ', got ' . var_export($actual, true) . ")\n";
    }
}

/**
 * @return array{status: int, headers: string, body: string, effective_url: string}
 */
function httpRequest(string $url, string $method = 'GET', array $postFields = [], string $cookieFile = '', bool $followRedirects = true, array $extraHeaders = []): array
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, $followRedirects);
    curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    if (! empty($extraHeaders)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $extraHeaders);
    }

    if ($cookieFile !== '') {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postFields));
    }

    $raw        = (string) curl_exec($ch);
    $status     = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $effUrl     = (string) curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    curl_close($ch);

    return [
        'status'        => $status,
        'headers'       => substr($raw, 0, $headerSize),
        'body'          => substr($raw, $headerSize),
        'effective_url' => $effUrl,
    ];
}

function extractCsrf(string $html): string
{
    if (preg_match('/name=["\']csrf_test_name["\']\s+value=["\']([^"\']+)["\']/i', $html, $m)) {
        return $m[1];
    }
    if (preg_match('/value=["\']([^"\']+)["\']\s+name=["\']csrf_test_name["\']/i', $html, $m)) {
        return $m[1];
    }

    return '';
}

echo "=== 1. Unit Tests: PricingService ===\n";
assertEquals(419000, PricingService::unitPriceForSize(429000, 'S'), 'Size S applies -Rp 10.000');
assertEquals(424000, PricingService::unitPriceForSize(429000, 'M'), 'Size M applies -Rp 5.000');
assertEquals(429000, PricingService::unitPriceForSize(429000, 'L'), 'Size L keeps base price');
assertEquals(444000, PricingService::unitPriceForSize(429000, 'XL'), 'Size XL applies +Rp 15.000');
assertEquals(459000, PricingService::unitPriceForSize(429000, '2XL'), 'Size 2XL applies +Rp 30.000');

if (! file_exists($dbFile)) {
    fwrite(STDERR, "SQLite DB missing at {$dbFile}\n");
    exit(1);
}

copy($dbFile, $dbBackup);

$port    = 8089;
$baseUrl = "http://127.0.0.1:{$port}";
$cmd     = ['php', '-S', "127.0.0.1:{$port}", '-t', $rootDir . DIRECTORY_SEPARATOR . 'public'];
$devNull = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
$proc    = proc_open($cmd, [0 => ['pipe', 'r'], 1 => ['file', $devNull, 'w'], 2 => ['file', $devNull, 'w']], $pipes, $rootDir);

if (! is_resource($proc)) {
    @unlink($dbBackup);
    fwrite(STDERR, "Failed to start PHP built-in server.\n");
    exit(1);
}

try {
    // Wait until server responds
    $ready = false;
    for ($i = 0; $i < 25; $i++) {
        $probe = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.2);
        if ($probe) {
            fclose($probe);
            $ready = true;
            break;
        }
        usleep(200000);
    }
    assertTrue($ready, 'Local test server started on 127.0.0.1:' . $port);

    echo "\n=== 2. Public Storefront & Assets ===\n";
    $r = httpRequest($baseUrl . '/', 'GET', [], $cookieJar);
    assertEquals(200, $r['status'], 'GET / returns 200');
    assertTrue(str_contains($r['body'], 'POP FASHION'), 'GET / renders Pop Fashion branding');
    assertTrue(str_contains($r['body'], 'heroNext'), 'GET / includes Hero Slider controls');

    $r = httpRequest($baseUrl . '/about', 'GET', [], $cookieJar);
    assertEquals(200, $r['status'], 'GET /about returns 200');

    $r = httpRequest($baseUrl . '/gallery', 'GET', [], $cookieJar);
    assertEquals(200, $r['status'], 'GET /gallery returns 200');
    assertTrue(substr_count($r['body'], 'uploads/products/') >= 14, 'GET /gallery displays all 14 product lookbook photos');

    $r = httpRequest($baseUrl . '/products?q=Balaclava', 'GET', [], $cookieJar);
    assertEquals(200, $r['status'], 'GET /products?q=Balaclava returns 200');
    assertTrue(str_contains($r['body'], 'Orbit Star Balaclava'), 'Product search filters correctly');

    $r = httpRequest($baseUrl . '/products?category=y2k-graphic-series', 'GET', [], $cookieJar);
    assertEquals(200, $r['status'], 'GET /products?category=y2k-graphic-series returns 200');
    assertTrue(str_contains($r['body'], 'Nova Star Stripe'), 'Category filter returns Y2K products');

    $detailSlug = 'orbit-star-balaclava-zip-hoodie-ash-grey';
    $r          = httpRequest($baseUrl . '/products/' . $detailSlug, 'GET', [], $cookieJar);
    assertEquals(200, $r['status'], 'GET /products/{slug} returns 200');
    assertTrue(str_contains($r['body'], 'pop-fashion-size-chart.webp'), 'Product detail includes WebP Size Chart modal');

    foreach ([
        '/assets/css/pop-fashion.css',
        '/assets/bootstrap/css/bootstrap.min.css',
        '/assets/htmx/htmx.min.js',
        '/assets/swiper/swiper-bundle.min.css',
        '/assets/swiper/swiper-bundle.min.js',
        '/assets/glightbox/glightbox.min.css',
        '/assets/glightbox/glightbox.min.js',
        '/assets/adminlte/css/adminlte.min.css',
        '/assets/adminlte/js/adminlte.min.js',
        '/assets/datatables/dataTables.min.js',
        '/assets/datatables/responsive.bootstrap5.min.css',
        '/uploads/products/pop-fashion-size-chart.webp',
    ] as $asset) {
        $ar = httpRequest($baseUrl . $asset, 'GET');
        assertEquals(200, $ar['status'], "Asset {$asset} returns 200");
    }

    // HTMX partial response check on catalog
    $hxCat = httpRequest($baseUrl . '/products?q=Balaclava', 'GET', [], $cookieJar, true, ['HX-Request: true']);
    assertEquals(200, $hxCat['status'], 'HTMX GET /products partial returns 200');
    assertTrue(! str_contains($hxCat['body'], '<!DOCTYPE html>'), 'HTMX catalog response returns partial HTML without full layout');
    assertTrue(str_contains($hxCat['body'], 'Orbit Star Balaclava'), 'HTMX catalog partial contains matching products');

    echo "\n=== 3. Security & Auth Guard Checks ===\n";
    $unauthCart = httpRequest($baseUrl . '/cart', 'GET', [], '', false);
    assertEquals(302, $unauthCart['status'], 'Unauthenticated GET /cart redirects (302)');

    $unauthAdmin = httpRequest($baseUrl . '/admin/dashboard', 'GET', [], '', false);
    assertEquals(302, $unauthAdmin['status'], 'Unauthenticated GET /admin/dashboard redirects (302)');

    $noCsrf = httpRequest($baseUrl . '/login', 'POST', ['email' => 'customer@popfashion.id', 'password' => 'customer123'], '', false);
    assertEquals(403, $noCsrf['status'], 'POST /login without CSRF token is rejected (403)');

    echo "\n=== 4. Customer Registration, Cart, Size Pricing & Checkout Flow ===\n";
    $regPage = httpRequest($baseUrl . '/register', 'GET', [], $cookieJar);
    $csrf    = extractCsrf($regPage['body']);
    assertTrue($csrf !== '', 'Register page exposes CSRF token');

    $testEmail = 'uas_tester_' . time() . '@popfashion.id';
    $regRes    = httpRequest($baseUrl . '/register', 'POST', [
        'csrf_test_name'   => $csrf,
        'name'             => 'Tester UAS',
        'phone'            => '081299887766',
        'email'            => $testEmail,
        'address'          => 'Jl. Soekarno Hatta No. 10, Malang, Jawa Timur',
        'password'         => 'secret123',
        'password_confirm' => 'secret123',
    ], $cookieJar);
    assertEquals(200, $regRes['status'], 'POST /register succeeds and lands on home');
    assertTrue(str_contains($regRes['body'], 'Tester UAS'), 'Session reflects newly registered customer');

    // Add Size XL (429.000 + 15.000 = 444.000) x 2 = 888.000
    $prodPage = httpRequest($baseUrl . '/products/' . $detailSlug, 'GET', [], $cookieJar);
    $csrf     = extractCsrf($prodPage['body']);
    $addCart  = httpRequest($baseUrl . '/cart/add', 'POST', [
        'csrf_test_name' => $csrf,
        'product_id'     => 1,
        'size'           => 'XL',
        'quantity'       => 2,
    ], $cookieJar);
    assertEquals(200, $addCart['status'], 'POST /cart/add succeeds');
    assertTrue(str_contains($addCart['body'], 'Rp 444.000'), 'Cart unit price reflects XL adjustment (+Rp 15.000)');
    assertTrue(str_contains($addCart['body'], 'Rp 888.000'), 'Cart line total shows 2 x Rp 444.000 = Rp 888.000');

    // Update qty to 1 via HTMX -> 444.000 + OOB navbar update
    if (preg_match('#/cart/update/(\d+)#', $addCart['body'], $mCart)) {
        $cartItemId = $mCart[1];
        $csrf       = extractCsrf($addCart['body']);
        $updCart    = httpRequest($baseUrl . '/cart/update/' . $cartItemId, 'POST', [
            'csrf_test_name' => $csrf,
            'quantity'       => 1,
        ], $cookieJar, true, ['HX-Request: true']);
        assertEquals(200, $updCart['status'], 'HTMX POST /cart/update succeeds');
        assertTrue(! str_contains($updCart['body'], '<!DOCTYPE html>'), 'HTMX cart update returns partial HTML');
        assertTrue(str_contains($updCart['body'], 'hx-swap-oob="true"'), 'HTMX cart update includes OOB navbar badge sync');
        assertTrue(str_contains($updCart['body'], 'Rp 444.000'), 'Updated cart subtotal becomes Rp 444.000');
    } else {
        assertTrue(false, 'Found cart item update URL in cart page');
    }

    // Checkout with Express (+30.000) => Total 474.000
    $coPage = httpRequest($baseUrl . '/checkout', 'GET', [], $cookieJar);
    assertEquals(200, $coPage['status'], 'GET /checkout returns 200');
    $csrf = extractCsrf($coPage['body']);

    $coRes = httpRequest($baseUrl . '/checkout', 'POST', [
        'csrf_test_name'   => $csrf,
        'recipient_name'   => 'Tester UAS',
        'recipient_phone'  => '081299887766',
        'shipping_address' => 'Jl. Soekarno Hatta No. 10, Malang, Jawa Timur',
        'shipping_method'  => 'express',
        'payment_method'   => 'qris',
        'notes'            => 'Uji checkout otomatis',
    ], $cookieJar);
    assertEquals(200, $coRes['status'], 'POST /checkout succeeds and shows invoice');
    assertTrue(str_contains($coRes['body'], 'Rp 474.000'), 'Invoice total is Rp 444.000 + Rp 30.000 = Rp 474.000');

    $orderCode = '';
    if (preg_match('/PF-\d{8}-[A-Z0-9]+/', $coRes['body'], $mCode)) {
        $orderCode = $mCode[0];
    }
    assertTrue($orderCode !== '', 'Generated order code captured (' . $orderCode . ')');

    // Simulate payment
    $csrf   = extractCsrf($coRes['body']);
    $payRes = httpRequest($baseUrl . '/orders/' . $orderCode . '/pay', 'POST', [
        'csrf_test_name' => $csrf,
    ], $cookieJar);
    assertEquals(200, $payRes['status'], 'POST /orders/{code}/pay succeeds');
    assertTrue(str_contains($payRes['body'], 'Lunas'), 'Payment status updated to Lunas');

    // Verify stock deducted in SQLite (18 -> 17)
    $pdo   = new PDO('sqlite:' . $dbFile);
    $stock = (int) $pdo->query('SELECT stock FROM products WHERE id = 1')->fetchColumn();
    assertEquals(17, $stock, 'Product #1 stock deducted atomically from 18 to 17');

    // Customer cannot access Admin Console
    $custAdmin = httpRequest($baseUrl . '/admin/dashboard', 'GET', [], $cookieJar, false);
    assertEquals(302, $custAdmin['status'], 'Customer is blocked from /admin/dashboard');

    // Logout customer
    $csrf = extractCsrf($payRes['body']);
    httpRequest($baseUrl . '/logout', 'POST', ['csrf_test_name' => $csrf], $cookieJar);

    echo "\n=== 5. Admin Console CRUD, Order Status & CSV Export Flow ===\n";
    $adminLoginPage = httpRequest($baseUrl . '/admin/login', 'GET', [], $cookieJar);
    $csrf           = extractCsrf($adminLoginPage['body']);
    $adminLogin     = httpRequest($baseUrl . '/admin/login', 'POST', [
        'csrf_test_name' => $csrf,
        'email'          => 'admin@popfashion.id',
        'password'       => 'admin123',
    ], $cookieJar);
    assertEquals(200, $adminLogin['status'], 'Admin login succeeds and opens dashboard');
    assertTrue(str_contains($adminLogin['body'], 'Total Omzet'), 'Admin dashboard renders KPI cards');
    assertTrue(str_contains($adminLogin['body'], 'adminlte.min.css'), 'Admin dashboard loads AdminLTE v4 stylesheet');

    // Create product
    $createForm = httpRequest($baseUrl . '/admin/products/create', 'GET', [], $cookieJar);
    $csrf       = extractCsrf($createForm['body']);
    $storeRes   = httpRequest($baseUrl . '/admin/products', 'POST', [
        'csrf_test_name' => $csrf,
        'name'           => 'Test Hoodie Temporary',
        'sku'            => 'PF-TST-999',
        'category_id'    => 1,
        'price'          => 350000,
        'stock'          => 9,
        'sizes'          => 'S,M,L,XL',
        'description'    => 'Produk uji sementara.',
    ], $cookieJar);
    assertEquals(200, $storeRes['status'], 'POST /admin/products creates product');
    assertTrue(str_contains($storeRes['body'], 'PF-TST-999'), 'Created product visible in admin product list');

    $newProdId = (int) $pdo->query("SELECT id FROM products WHERE sku = 'PF-TST-999'")->fetchColumn();
    assertTrue($newProdId > 0, 'Created product persisted in SQLite');

    // Update stock & delete product
    $csrf = extractCsrf($storeRes['body']);
    $stkRes = httpRequest($baseUrl . '/admin/products/' . $newProdId . '/stock', 'POST', [
        'csrf_test_name' => $csrf,
        'stock'          => 25,
    ], $cookieJar);
    assertEquals(200, $stkRes['status'], 'POST /admin/products/{id}/stock succeeds');
    assertEquals(25, (int) $pdo->query("SELECT stock FROM products WHERE id = {$newProdId}")->fetchColumn(), 'Stock updated to 25 in SQLite');

    $csrf   = extractCsrf($stkRes['body']);
    $delRes = httpRequest($baseUrl . '/admin/products/' . $newProdId . '/delete', 'POST', [
        'csrf_test_name' => $csrf,
    ], $cookieJar);
    assertEquals(200, $delRes['status'], 'POST /admin/products/{id}/delete succeeds');
    assertEquals(0, (int) $pdo->query("SELECT COUNT(*) FROM products WHERE id = {$newProdId}")->fetchColumn(), 'Deleted product removed from SQLite');

    // Update order status to completed
    $ordDetail = httpRequest($baseUrl . '/admin/orders/' . $orderCode, 'GET', [], $cookieJar);
    assertEquals(200, $ordDetail['status'], 'GET /admin/orders/{code} returns 200');
    $csrf      = extractCsrf($ordDetail['body']);
    $updStatus = httpRequest($baseUrl . '/admin/orders/' . $orderCode . '/status', 'POST', [
        'csrf_test_name' => $csrf,
        'payment_status' => 'paid',
        'order_status'   => 'completed',
    ], $cookieJar);
    assertEquals(200, $updStatus['status'], 'POST /admin/orders/{code}/status succeeds');
    assertEquals('completed', (string) $pdo->query("SELECT order_status FROM orders WHERE order_code = '{$orderCode}'")->fetchColumn(), 'Order status updated to completed');

    // Admin categories, customers, reports & CSV export
    foreach (['/admin/categories', '/admin/customers', '/admin/reports'] as $admRoute) {
        $ar = httpRequest($baseUrl . $admRoute, 'GET', [], $cookieJar);
        assertEquals(200, $ar['status'], "GET {$admRoute} returns 200");
    }

    $csvRes = httpRequest($baseUrl . '/admin/reports/export', 'GET', [], $cookieJar);
    assertEquals(200, $csvRes['status'], 'GET /admin/reports/export returns 200');
    assertTrue(str_contains(strtolower($csvRes['headers']), 'text/csv'), 'Export endpoint sends text/csv header');
    assertTrue(str_contains($csvRes['body'], $orderCode), 'Exported CSV contains newly created order code');

    unset($pdo);
} finally {
    foreach ($pipes as $pipe) {
        if (is_resource($pipe)) {
            fclose($pipe);
        }
    }
    proc_terminate($proc);
    proc_close($proc);

    if (file_exists($cookieJar)) {
        @unlink($cookieJar);
    }
    if (file_exists($dbBackup)) {
        copy($dbBackup, $dbFile);
        @unlink($dbBackup);
    }
}

echo "\n=== Summary: {$passed} passed, {$failed} failed ===\n";
exit($failed > 0 ? 1 : 0);
