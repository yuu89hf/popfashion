<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Services\PricingService;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function index(): string
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $search       = $this->request->getGet('q');
        $categorySlug = $this->request->getGet('category');
        $sort         = $this->request->getGet('sort');

        $viewData = $this->sharedViewData([
            'title'          => 'Katalog Produk — Pop Fashion',
            'products'       => $productModel->getCatalog($search, $categorySlug, $sort),
            'categories'     => $categoryModel->getWithProductCounts(),
            'activeSearch'   => (string) ($search ?? ''),
            'activeCategory' => (string) ($categorySlug ?? ''),
            'activeSort'     => (string) ($sort ?? 'newest'),
        ]);

        if ($this->request->hasHeader('HX-Request')) {
            return view('store/partials/product_grid', $viewData);
        }

        return view('store/products', $viewData);
    }

    public function show(string $slug): string
    {
        $productModel = new ProductModel();
        $product      = $productModel->findBySlugWithCategory($slug);

        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $related = $productModel->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.category_id', $product['category_id'])
            ->where('products.id !=', $product['id'])
            ->findAll(4);

        $sizes = array_values(array_filter(array_map('trim', explode(',', (string) ($product['sizes'] ?? 'S,M,L,XL,2XL')))));

        $galleryImages = json_decode((string) ($product['gallery_images'] ?? ''), true);
        if (! is_array($galleryImages) || empty($galleryImages)) {
            $galleryImages = array_values(array_filter([$product['image'], $product['secondary_image']]));
        }

        return view('store/product_detail', $this->sharedViewData([
            'title'           => $product['name'] . ' — Pop Fashion',
            'product'         => $product,
            'sizes'           => $sizes,
            'sizeAdjustments' => PricingService::SIZE_ADJUSTMENTS,
            'galleryImages'   => $galleryImages,
            'related'         => $related,
        ]));
    }
}
