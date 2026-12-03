<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'category_id',
        'name',
        'slug',
        'sku',
        'description',
        'price',
        'stock',
        'image',
        'secondary_image',
        'gallery_images',
        'sizes',
        'is_featured',
    ];

    public function getCatalog(?string $search = null, ?string $categorySlug = null, ?string $sort = null): array
    {
        $builder = $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'left');

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $builder->groupStart()
                ->like('products.name', $term)
                ->orLike('products.description', $term)
                ->orLike('products.sku', $term)
                ->orLike('categories.name', $term)
                ->groupEnd();
        }

        if ($categorySlug !== null && trim($categorySlug) !== '') {
            $builder->where('categories.slug', trim($categorySlug));
        }

        switch ($sort) {
            case 'price_asc':
                $builder->orderBy('products.price', 'ASC');
                break;
            case 'price_desc':
                $builder->orderBy('products.price', 'DESC');
                break;
            case 'oldest':
                $builder->orderBy('products.created_at', 'ASC');
                break;
            default:
                $builder->orderBy('products.is_featured', 'DESC')
                    ->orderBy('products.id', 'DESC');
                break;
        }

        return $builder->findAll();
    }

    public function findBySlugWithCategory(string $slug): ?array
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.slug', $slug)
            ->first();
    }

    public function getFeatured(int $limit = 4): array
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.is_featured', 1)
            ->orderBy('products.id', 'ASC')
            ->findAll($limit);
    }
}
