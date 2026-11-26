<?php

namespace App\Controllers;

use App\Models\DemoCatalog;
use CodeIgniter\HTTP\ResponseInterface;

class ProductController extends BaseController
{
    public function index(): string|ResponseInterface
    {
        return $this->catalog($this->query('category'));
    }

    public function category(string $slug): string|ResponseInterface
    {
        return $this->catalog($slug);
    }

    public function detail(string $id): string|ResponseInterface
    {
        $catalog = new DemoCatalog();
        $product = $catalog->activeProducts()[$id] ?? null;
        if ($product === null) {
            return $this->notFound('Produk tidak ditemukan');
        }

        return view('frontend/product_detail', [
            'title' => $product['name'],
            'activePage' => 'products',
            'categories' => $catalog->categories(),
            'product' => $product,
        ]);
    }

    private function catalog(string $category): string|ResponseInterface
    {
        $catalog = new DemoCatalog();
        $categories = $catalog->categories();
        if ($category !== '' && ! isset($categories[$category])) {
            return $this->notFound('Kategori tidak ditemukan');
        }

        $search = $this->query('q');
        $sort = $this->query('sort');
        $sortOptions = ['latest' => 'Produk terbaru', 'price-asc' => 'Harga terendah', 'price-desc' => 'Harga tertinggi'];
        if (! isset($sortOptions[$sort])) {
            $sort = 'latest';
        }

        $products = array_filter($catalog->activeProducts(), static function (array $product) use ($category, $search): bool {
            return ($category === '' || $product['category'] === $category)
                && ($search === '' || mb_stripos($product['name'], $search) !== false);
        });

        if ($sort !== 'latest') {
            $direction = $sort === 'price-asc' ? 1 : -1;
            usort($products, static fn (array $first, array $second): int => $direction * ($first['price'] <=> $second['price']));
        }

        return view('frontend/products', [
            'title' => $categories[$category]['name'] ?? 'Katalog',
            'activePage' => $category === '' ? 'products' : 'categories',
            'categories' => $categories,
            'selectedCategory' => $category,
            'search' => $search,
            'sort' => $sort,
            'sortOptions' => $sortOptions,
            'products' => $products,
        ]);
    }

    private function query(string $key): string
    {
        $value = $this->request->getGet($key);

        return is_string($value) ? mb_substr(trim($value), 0, 100) : '';
    }

    private function notFound(string $title): ResponseInterface
    {
        return $this->response->setStatusCode(404)->setBody(view('frontend/not_found', [
            'title' => $title,
            'categories' => (new DemoCatalog())->categories(),
        ]));
    }
}
