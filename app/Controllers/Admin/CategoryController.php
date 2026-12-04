<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Services\AdminLogService;
use CodeIgniter\HTTP\RedirectResponse;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();

        return view('admin/categories/index', $this->sharedViewData([
            'title'      => 'Kelola Kategori - Pop Fashion Console',
            'activeMenu' => 'categories',
            'categories' => $categoryModel->getWithProductCounts(),
        ]));
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name          = trim((string) $this->request->getPost('name'));
        $slug          = url_title($name, '-', true) ?: 'category-' . time();
        $categoryModel = new CategoryModel();

        if ($categoryModel->where('slug', $slug)->first()) {
            $slug .= '-' . time();
        }

        $categoryModel->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')),
        ]);

        AdminLogService::record(
            'create',
            'category',
            (string) $categoryModel->getInsertID(),
            'Tambah kategori "' . $name . '"',
            ['slug' => $slug]
        );

        return redirect()->to('/admin/categories')->with('success', 'Kategori "' . $name . '" ditambahkan.');
    }

    public function update(int $id): RedirectResponse
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $name = trim((string) $this->request->getPost('name'));
        if (strlen($name) < 2) {
            return redirect()->to('/admin/categories')->with('error', 'Nama kategori minimal 2 karakter.');
        }

        $categoryModel->update($id, [
            'name'        => $name,
            'description' => trim((string) $this->request->getPost('description')),
        ]);

        AdminLogService::record(
            'update',
            'category',
            (string) $id,
            'Edit kategori "' . $name . '"',
            ['nama_lama' => $category['name'], 'nama_baru' => $name]
        );

        return redirect()->to('/admin/categories')->with('success', 'Kategori diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $productModel = new ProductModel();
        $usedCount    = $productModel->where('category_id', $id)->countAllResults();

        if ($usedCount > 0) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh ' . $usedCount . ' produk.');
        }

        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $categoryModel->delete($id);

        AdminLogService::record(
            'delete',
            'category',
            (string) $id,
            'Hapus kategori "' . $category['name'] . '"',
            ['nama' => $category['name'], 'slug' => $category['slug']]
        );

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
