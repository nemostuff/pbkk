<?php

namespace App\Database\Seeds;

use App\Models\CategoryModel;
use App\Models\DemoCatalog;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use CodeIgniter\Database\Seeder;
use RuntimeException;

class ProductSeeder extends Seeder
{
    public function run()
    {
        helper('url');
        $demo = new DemoCatalog();
        $categories = new CategoryModel($this->db);
        $products = new ProductModel($this->db);
        $images = new ProductImageModel($this->db);
        $descriptions = [
            'fashion' => 'Produk fashion',
            'elektronik' => 'Produk elektronik',
            'olahraga' => 'Perlengkapan olahraga',
        ];
        $catalog = $demo->activeProducts();
        $catalog[] = ['name' => 'Ransel Arsip', 'category' => 'aksesoris', 'price' => 220000, 'stock' => 0,
            'description' => 'Contoh produk nonaktif untuk pengujian katalog.', 'image' => 'backpack.jpg', 'status' => 'tidak_tersedia'];
        $catalog[] = ['name' => 'Sepatu Sneakers', 'category' => 'fashion', 'price' => 299000, 'stock' => 15,
            'description' => 'Sepatu kasual.', 'image' => 'sneakers.jpg'];
        $catalog[] = ['name' => 'Headphone Bluetooth', 'category' => 'elektronik', 'price' => 350000, 'stock' => 10,
            'description' => 'Headphone nirkabel.', 'image' => 'headphone.jpg'];
        $catalog[] = ['name' => 'Botol Minum Perjalanan', 'category' => 'olahraga', 'price' => 89000, 'stock' => 3,
            'description' => 'Produk contoh untuk pemantauan stok rendah.', 'image' => 'bottle.jpg'];

        $this->db->transBegin();
        try {
            $categoryIds = [];
            foreach ($demo->categories() as $slug => $category) {
                $existing = $categories->where('slug', $slug)->first();
                $categoryIds[$slug] = $existing['id_category'] ?? $categories->insert([
                    'slug' => $slug,
                    'name' => $category['name'],
                    'description' => $descriptions[$slug] ?? null,
                ]);
                if (! $categoryIds[$slug]) {
                    throw new RuntimeException('Kategori contoh tidak dapat disimpan.');
                }
            }

            foreach ($catalog as $row) {
                $slug = url_title($row['name'], '-', true);
                if ($products->where('slug', $slug)->first()) {
                    continue;
                }
                $id = $products->insert([
                    'slug' => $slug,
                    'id_category' => $categoryIds[$row['category']],
                    'name' => $row['name'],
                    'description' => $row['description'],
                    'price' => $row['price'],
                    'stock' => $row['stock'],
                    'status' => $row['status'] ?? 'tersedia',
                ]);
                if (! $id || ! $images->insert([
                    'id_product' => $id, 'image' => 'demo/' . $row['image'], 'is_primary' => 1,
                ])) {
                    throw new RuntimeException('Produk contoh tidak dapat disimpan.');
                }
                if ($slug === 'wireless-headphone' && ! $images->insert([
                    'id_product' => $id, 'image' => 'demo/banners/headphone.jpg', 'is_primary' => 0,
                ])) {
                    throw new RuntimeException('Galeri contoh tidak dapat disimpan.');
                }
            }

            if (! $this->db->transStatus() || ! $this->db->transCommit()) {
                throw new RuntimeException('Data contoh tidak dapat disimpan.');
            }
        } catch (\Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }
    }
}
