<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class CategoryController extends BaseController
{
    private const PATH = 'admin/categories';
    private CategoryModel $categories;

    public function __construct()
    {
        $this->categories = new CategoryModel();
    }

    public function index(): string
    {
        return view(self::PATH . '/index', [
            'title' => 'Kategori',
            'categories' => $this->categories->withProductCounts(),
        ]);
    }

    public function create(): string
    {
        return view(self::PATH . '/create', ['title' => 'Tambah Kategori', 'category' => []]);
    }

    public function store(): RedirectResponse
    {
        return $this->save(null);
    }

    public function edit(string $id): string
    {
        return view(self::PATH . '/edit', ['title' => 'Ubah Kategori', 'category' => $this->category(catalog_id($id))]);
    }

    public function update(string $id): RedirectResponse
    {
        return $this->save($this->category(catalog_id($id)));
    }

    public function delete(string $id): RedirectResponse
    {
        $id = catalog_id($id);
        $this->category($id);
        $list = redirect()->to(site_url(self::PATH));
        $products = new ProductModel();
        if ($products->where('id_category', $id)->countAllResults() > 0) {
            return $list->with('error', 'Kategori masih memiliki produk.');
        }

        try {
            if (! $this->categories->delete($id)) {
                $error = db_connect()->error();
                return $list->with('error', (int) $error['code'] === 1451
                    ? 'Kategori masih memiliki produk.' : 'Kategori gagal dihapus.');
            }
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $error) {
            return $list->with('error', (int) $error->getCode() === 1451
                ? 'Kategori masih memiliki produk.' : 'Kategori gagal dihapus.');
        }

        return $list->with('success', 'Kategori berhasil dihapus.');
    }

    private function category(int $id): array
    {
        return $this->categories->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function save(?array $category): RedirectResponse
    {
        $id = $category['id_category'] ?? null;
        $form = $id === null ? '/create' : '/edit/' . $id;
        $data = $this->request->getPost(['name', 'description']);
        if (is_string($data['name'])) {
            $data['name'] = trim($data['name']);
        }
        $rules = [
            'name' => ['rules' => 'required|string|min_length[3]|max_length[100]',
                'errors' => array_fill_keys(['required', 'string', 'min_length', 'max_length'], 'Nama kategori harus berisi 3 sampai 100 karakter.')],
            'description' => ['rules' => 'permit_empty|string|max_length[10000]',
                'errors' => ['string' => 'Deskripsi harus berupa teks.', 'max_length' => 'Deskripsi maksimal 10.000 karakter.']],
        ];
        if (! $this->validateData($data, $rules)) {
            return redirect()->to(site_url(self::PATH . $form))->withInput()->with('errors', $this->validator->getErrors());
        }
        $data['slug'] = $category['slug'] ?? catalog_slug($this->categories, $data['name'], 'kategori', 120);

        try {
            $saved = $id === null ? $this->categories->insert($data) : $this->categories->update($id, $data);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $error) {
            log_message('error', 'Could not save category: {code}', ['code' => $error->getCode()]);
            $saved = false;
        }
        if (! $saved) {
            return redirect()->to(site_url(self::PATH . $form))->withInput()->with('error', 'Kategori gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url(self::PATH))
            ->with('success', $id === null ? 'Kategori berhasil ditambahkan.' : 'Kategori berhasil diperbarui.');
    }
}
