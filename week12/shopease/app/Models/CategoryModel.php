<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id_category';
    protected $returnType = 'array';
    protected $allowedFields = ['name', 'slug', 'description'];
    protected $useTimestamps = true;

    public function withProductCounts(): array
    {
        return $this->select('categories.*, (SELECT COUNT(*) FROM products WHERE products.id_category = categories.id_category) AS product_count', false)
            ->orderBy('name')->findAll();
    }

    public function bySlug(): array
    {
        $icons = (new DemoCatalog())->categories();
        $categories = [];
        foreach ($this->orderBy('id_category')->findAll() as $category) {
            $slug = $category['slug'];
            $categories[$slug] = $category + ['icon' => $icons[$slug]['icon'] ?? 'tag'];
        }

        return $categories;
    }
}
