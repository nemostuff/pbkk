<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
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
        $product = (new ProductModel())->listing(status: 'tersedia')->where('products.id_product', $id)->first();
        if ($product === null) {
            return $this->notFound('Produk tidak ditemukan');
        }

        return view('frontend/product_detail', [
            'title' => $product['name'],
            'activePage' => 'products',
            'categories' => (new CategoryModel())->bySlug(),
            'product' => $product,
            'images' => (new ProductImageModel())->gallery((int) $product['id']),
        ]);
    }

    private function catalog(string $category): string|ResponseInterface
    {
        $categories = (new CategoryModel())->bySlug();
        if ($category !== '' && ! isset($categories[$category])) {
            return $this->notFound('Kategori tidak ditemukan');
        }

        $search = $this->query('q');
        $sort = $this->query('sort');
        $sortOptions = ['latest' => 'Produk terbaru', 'price-asc' => 'Harga terendah', 'price-desc' => 'Harga tertinggi'];
        if (! isset($sortOptions[$sort])) {
            $sort = 'latest';
        }

        $model = new ProductModel();
        $categoryId = isset($categories[$category]) ? (int) $categories[$category]['id_category'] : null;
        $products = $model->listing($search, $categoryId, 'tersedia', sort: $sort)
            ->paginate(12, 'default', max(1, (int) $this->query('page')));

        return view('frontend/products', [
            'title' => $categories[$category]['name'] ?? 'Katalog',
            'activePage' => $category === '' ? 'products' : 'categories',
            'categories' => $categories,
            'selectedCategory' => $category,
            'search' => $search,
            'sort' => $sort,
            'sortOptions' => $sortOptions,
            'products' => $products,
            'pager' => $model->pager->only(['q', 'category', 'sort', 'page']),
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
            'categories' => (new CategoryModel())->bySlug(),
        ]));
    }
}
