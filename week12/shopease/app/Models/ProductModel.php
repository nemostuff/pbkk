<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Catalog;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id_product';
    protected $returnType = 'array';
    protected $allowedFields = ['id_category', 'name', 'slug', 'description', 'price', 'stock', 'status'];
    protected $useTimestamps = true;

    public function listing(string $search = '', ?int $category = null, string $status = '', string $stock = '', string $sort = 'latest'): self
    {
        $this->select('products.*, products.id_product AS id, categories.name AS categoryName, categories.slug AS category')
            ->select('(SELECT image FROM product_images WHERE product_images.id_product = products.id_product
                ORDER BY is_primary DESC, id_image ASC LIMIT 1) AS image', false)
            ->join('categories', 'categories.id_category = products.id_category');
        if ($search !== '') {
            $this->like('products.name', $search);
        }
        if ($category !== null) {
            $this->where('products.id_category', $category);
        }
        if ($status !== '') {
            $this->where('products.status', $status);
        }
        $this->filterStock($stock);
        if (in_array($sort, ['price-asc', 'price-desc'], true)) {
            $this->orderBy('products.price', $sort === 'price-asc' ? 'ASC' : 'DESC');
        }

        return $this->orderBy('products.created_at', 'DESC')->orderBy('products.id_product', 'DESC');
    }

    public function filterStock(string $stock): self
    {
        $threshold = config(Catalog::class)->lowStock;

        return match ($stock) {
            'empty' => $this->where('products.stock', 0),
            'low' => $this->where('products.stock >', 0)->where('products.stock <=', $threshold),
            'normal' => $this->where('products.stock >', $threshold),
            default => $this,
        };
    }

    public function dashboard(): array
    {
        return [
            'stats' => [
                'Total Produk' => $this->countAllResults(),
                'Total Kategori' => (new CategoryModel())->countAllResults(),
                'Produk Tersedia' => $this->where('status', 'tersedia')->countAllResults(),
                'Produk Tidak Tersedia' => $this->where('status', 'tidak_tersedia')->countAllResults(),
                'Produk Stok Rendah' => $this->filterStock('low')->countAllResults(),
                'Produk Stok Habis' => $this->filterStock('empty')->countAllResults(),
            ],
            'recent' => $this->listing()->findAll(5),
            'lowStock' => $this->filterStock('low')->orderBy('stock')->orderBy('id_product')->findAll(5),
        ];
    }

    public function lock(int $id): ?array
    {
        $table = $this->db->protectIdentifiers($this->table, true);

        return $this->db->query("SELECT * FROM {$table} WHERE id_product = ? FOR UPDATE", [$id])->getRowArray();
    }
}
