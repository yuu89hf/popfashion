<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Services\AdminLogService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class ProductController extends BaseController
{
    public function index(): string
    {
        $productModel = new ProductModel();
        $search       = $this->request->getGet('q');

        return view('admin/products/index', $this->sharedViewData([
            'title'        => 'Kelola Produk & Stok - Pop Fashion Console',
            'activeMenu'   => 'products',
            'products'     => $productModel->getCatalog($search),
            'activeSearch' => (string) ($search ?? ''),
        ]));
    }

    public function create(): string
    {
        $categoryModel = new CategoryModel();

        return view('admin/products/form', $this->sharedViewData([
            'title'      => 'Tambah Produk - Pop Fashion Console',
            'activeMenu' => 'products',
            'product'    => null,
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
        ]));
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'name'        => 'required|min_length[3]|max_length[160]',
            'category_id' => 'required|integer',
            'sku'         => 'required|max_length[60]|is_unique[products.sku]',
            'price'       => 'required|integer|greater_than[0]',
            'stock'       => 'required|integer|greater_than_equal_to[0]',
            'description' => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name      = trim((string) $this->request->getPost('name'));
        $slug      = $this->makeUniqueSlug($name);
        $imageName = $this->handleImageUpload('image', $slug);

        $sku          = strtoupper(trim((string) $this->request->getPost('sku')));
        $price        = (int) $this->request->getPost('price');
        $stock        = (int) $this->request->getPost('stock');
        $productModel = new ProductModel();
        $productModel->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => $slug,
            'sku'         => $sku,
            'description' => trim((string) $this->request->getPost('description')),
            'price'       => $price,
            'stock'       => $stock,
            'image'       => $imageName ?: 'clasp-lock-heavyweight-hoodie-heather-grey.webp',
            'sizes'       => trim((string) ($this->request->getPost('sizes') ?: 'S,M,L,XL,2XL')),
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
        ]);

        $newId = (int) $productModel->getInsertID();
        AdminLogService::record(
            'create',
            'product',
            (string) $newId,
            'Tambah produk "' . $name . '" (' . $sku . ')',
            ['sku' => $sku, 'price' => $price, 'stock' => $stock]
        );

        return redirect()->to('/admin/products')->with('success', 'Produk "' . $name . '" berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();
        $product       = $productModel->find($id);

        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('admin/products/form', $this->sharedViewData([
            'title'      => 'Edit Produk - Pop Fashion Console',
            'activeMenu' => 'products',
            'product'    => $product,
            'categories' => $categoryModel->orderBy('name', 'ASC')->findAll(),
        ]));
    }

    public function update(int $id): RedirectResponse
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);

        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[3]|max_length[160]',
            'category_id' => 'required|integer',
            'sku'         => 'required|max_length[60]|is_unique[products.sku,id,' . $id . ']',
            'price'       => 'required|integer|greater_than[0]',
            'stock'       => 'required|integer|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name      = trim((string) $this->request->getPost('name'));
        $sku       = strtoupper(trim((string) $this->request->getPost('sku')));
        $price     = (int) $this->request->getPost('price');
        $stock     = (int) $this->request->getPost('stock');
        $imageName = $this->handleImageUpload('image', $product['slug']) ?: $product['image'];

        $productModel->update($id, [
            'category_id' => (int) $this->request->getPost('category_id'),
            'name'        => $name,
            'sku'         => $sku,
            'description' => trim((string) $this->request->getPost('description')),
            'price'       => $price,
            'stock'       => $stock,
            'image'       => $imageName,
            'sizes'       => trim((string) ($this->request->getPost('sizes') ?: 'S,M,L,XL,2XL')),
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
        ]);

        AdminLogService::record(
            'update',
            'product',
            (string) $id,
            'Edit produk "' . $name . '" (' . $sku . ')',
            [
                'sebelum' => ['nama' => $product['name'], 'harga' => (int) $product['price'], 'stok' => (int) $product['stock']],
                'sesudah' => ['nama' => $name, 'harga' => $price, 'stok' => $stock],
            ]
        );

        return redirect()->to('/admin/products')->with('success', 'Produk "' . $name . '" berhasil diperbarui.');
    }

    public function updateStock(int $id): RedirectResponse
    {
        $stock        = max(0, (int) $this->request->getPost('stock'));
        $productModel = new ProductModel();
        $product      = $productModel->find($id);

        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $productModel->update($id, ['stock' => $stock]);

        AdminLogService::record(
            'stock',
            'product',
            (string) $id,
            'Ubah stok "' . $product['name'] . '" (' . $product['stock'] . ' -> ' . $stock . ')',
            ['stok_lama' => (int) $product['stock'], 'stok_baru' => $stock, 'sku' => $product['sku']]
        );

        return redirect()->to('/admin/products')->with('success', 'Stok "' . $product['name'] . '" diperbarui menjadi ' . $stock . ' pcs.');
    }

    public function delete(int $id): RedirectResponse
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);

        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $productModel->delete($id);

        AdminLogService::record(
            'delete',
            'product',
            (string) $id,
            'Hapus produk "' . $product['name'] . '" (' . $product['sku'] . ')',
            ['nama' => $product['name'], 'sku' => $product['sku'], 'harga' => (int) $product['price'], 'stok' => (int) $product['stock']]
        );

        return redirect()->to('/admin/products')->with('success', 'Produk "' . $product['name'] . '" berhasil dihapus.');
    }

    private function handleImageUpload(string $fieldName, string $slugBase = 'product'): ?string
    {
        $file = $this->request->getFile($fieldName);
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
        $ext     = strtolower($file->getClientExtension());
        if (! in_array($ext, $allowed, true)) {
            return null;
        }

        $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'products';
        $safeBase  = preg_replace('/[^a-z0-9\-]/', '', strtolower($slugBase)) ?: 'product';
        $finalName = $safeBase . '-' . time() . '.webp';
        $destPath  = $uploadDir . DIRECTORY_SEPARATOR . $finalName;

        if ($ext === 'webp') {
            $file->move($uploadDir, $finalName);

            return $finalName;
        }

        $tempPath = $file->getTempName();
        $img      = match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($tempPath),
            'png'         => @imagecreatefrompng($tempPath),
            'avif'        => function_exists('imagecreatefromavif') ? @imagecreatefromavif($tempPath) : false,
            default       => false,
        };

        if ($img) {
            imagepalettetotruecolor($img);
            imagealphablending($img, true);
            imagesavealpha($img, true);
            imagewebp($img, $destPath, 85);
            imagedestroy($img);

            return $finalName;
        }

        $fallbackName = $safeBase . '-' . time() . '.' . $ext;
        $file->move($uploadDir, $fallbackName);

        return $fallbackName;
    }

    private function makeUniqueSlug(string $name): string
    {
        $base = url_title($name, '-', true);
        if ($base === '') {
            $base = 'product';
        }

        $productModel = new ProductModel();
        $slug         = $base;
        $counter      = 2;

        while ($productModel->where('slug', $slug)->first()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
