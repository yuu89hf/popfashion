<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        return view('store/home', $this->sharedViewData([
            'title'            => 'Pop Fashion — Streetwear & Heavyweight Archive',
            'featuredProducts' => $productModel->getFeatured(4),
            'latestProducts'   => $productModel->getCatalog(null, null, 'newest'),
            'categories'       => $categoryModel->getWithProductCounts(),
        ]));
    }

    public function about(): string
    {
        return view('store/about', $this->sharedViewData([
            'title' => 'About Us — Pop Fashion',
        ]));
    }

    public function gallery(): string
    {
        $productModel = new ProductModel();
        $products     = $productModel->getCatalog();

        $lookbook = [];
        foreach ($products as $prod) {
            $images = json_decode((string) ($prod['gallery_images'] ?? ''), true);
            if (! is_array($images) || empty($images)) {
                $images = array_values(array_filter([$prod['image'], $prod['secondary_image']]));
            }

            foreach ($images as $idx => $imgFile) {
                $lookbook[] = [
                    'image'         => $imgFile,
                    'product_name'  => $prod['name'],
                    'product_slug'  => $prod['slug'],
                    'category_name' => $prod['category_name'] ?? 'Collection',
                    'price'         => (int) $prod['price'],
                    'angle'         => 'Angle 0' . ($idx + 1),
                ];
            }
        }

        return view('store/gallery', $this->sharedViewData([
            'title'    => 'Lookbook Gallery — Pop Fashion',
            'lookbook' => $lookbook,
        ]));
    }
}
