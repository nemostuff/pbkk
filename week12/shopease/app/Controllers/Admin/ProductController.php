<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ProductUploads;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Catalog;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class ProductController extends BaseController
{
    private const PATH = 'admin/products';
    private const STOCK_RULE = 'required|is_natural|less_than_equal_to[2147483647]';
    private const STOCK_ERROR = 'Stok harus berupa bilangan bulat antara 0 dan 2.147.483.647.';
    private const STATUSES = ['tersedia' => 'Tersedia', 'tidak_tersedia' => 'Tidak Tersedia'];

    private BaseConnection $db;
    private ProductModel $products;
    private CategoryModel $categories;
    private ProductImageModel $images;
    private ProductUploads $uploads;

    public function __construct()
    {
        $this->db = db_connect();
        $this->products = new ProductModel($this->db);
        $this->categories = new CategoryModel($this->db);
        $this->images = new ProductImageModel($this->db);
        $this->uploads = new ProductUploads();
    }

    public function index(): string
    {
        return $this->listing(false);
    }

    public function inventory(): string
    {
        return $this->listing(true);
    }

    private function listing(bool $inventory): string
    {
        $stockOptions = ['normal' => 'Stok Normal', 'low' => 'Stok Rendah', 'empty' => 'Stok Habis'];
        $filters = [];
        foreach (['q', 'category', 'status', 'stock', 'page'] as $key) {
            $value = $this->request->getGet($key);
            $filters[$key] = is_string($value) ? mb_substr(trim($value), 0, 150) : '';
        }
        $category = filter_var($filters['category'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        $filters['category'] = $category ? (string) $category : '';
        $filters['status'] = isset(self::STATUSES[$filters['status']]) ? $filters['status'] : '';
        $filters['stock'] = isset($stockOptions[$filters['stock']]) ? $filters['stock'] : '';
        $page = max(1, (int) $filters['page']);
        $perPage = config(Catalog::class)->pageSize;
        $products = $this->products->listing($filters['q'], $category ?: null, $filters['status'], $filters['stock'])
            ->paginate($perPage, 'default', $page);

        return view(self::PATH . '/index', [
            'title' => $inventory ? 'Inventaris' : 'Produk',
            'inventory' => $inventory,
            'products' => $products,
            'pager' => $this->products->pager->only(['q', 'category', 'status', 'stock', 'page']),
            'perPage' => $perPage,
            'categories' => $this->categories->orderBy('name')->findAll(),
            'statuses' => self::STATUSES,
            'stockOptions' => $stockOptions,
            'filters' => $filters,
        ]);
    }

    public function create(): string
    {
        return $this->form();
    }

    public function store(): RedirectResponse
    {
        return $this->save(null);
    }

    public function edit(string $id): string
    {
        return $this->form($this->product(catalog_id($id)));
    }

    public function update(string $id): RedirectResponse
    {
        $id = catalog_id($id);
        $this->product($id);
        return $this->save($id);
    }

    private function form(array $product = []): string
    {
        $id = $product['id_product'] ?? null;

        return view(self::PATH . ($id === null ? '/create' : '/edit'), [
            'title' => $id === null ? 'Tambah Produk' : 'Ubah Produk',
            'product' => $product,
            'categories' => $this->categories->orderBy('name')->findAll(),
            'statuses' => self::STATUSES,
            'images' => $id === null ? [] : $this->images->gallery((int) $id),
            'imageLimit' => config(Catalog::class)->imagesPerUpload,
        ]);
    }

    private function save(?int $id): RedirectResponse
    {
        $form = $id === null ? '/create' : '/edit/' . $id;
        $data = $this->request->getPost(['name', 'id_category', 'description', 'price', 'stock', 'status']);
        if (is_string($data['name'])) {
            $data['name'] = trim($data['name']);
        }
        $rules = [
            'name' => $this->rule('required|string|min_length[3]|max_length[150]', 'Nama produk harus berisi 3 sampai 150 karakter.'),
            'id_category' => $this->rule('required|is_natural_no_zero|less_than_equal_to[2147483647]|is_not_unique[categories.id_category]', 'Pilih kategori yang masih ada.'),
            'description' => $this->rule('permit_empty|string|max_length[10000]', 'Deskripsi harus berupa teks maksimal 10.000 karakter.'),
            'price' => $this->rule('required|regex_match[/\A[0-9]{1,10}(?:\.[0-9]{1,2})?\z/]', 'Harga harus 0 sampai 9.999.999.999,99 dengan maksimal dua angka desimal.'),
            'stock' => $this->rule(self::STOCK_RULE, self::STOCK_ERROR),
            'status' => $this->rule('required|in_list[tersedia,tidak_tersedia]', 'Pilih status produk yang valid.'),
        ];
        $errors = $this->validateData($data, $rules) ? [] : $this->validator->getErrors();
        try {
            $files = $this->uploads->validate($this->request->getFiles()['images'] ?? []);
        } catch (InvalidArgumentException|\TypeError $error) {
            $errors['images'] = $error instanceof InvalidArgumentException ? $error->getMessage() : 'Pilih gambar melalui kolom Gambar Produk.';
        }
        if ($errors) {
            return redirect()->to(site_url(self::PATH . $form))->withInput()->with('errors', $errors);
        }

        $moved = [];
        try {
            $this->transaction($id, function (?array $existing) use ($data, $files, &$moved): void {
                $data['slug'] = $existing['slug'] ?? catalog_slug($this->products, $data['name'], 'produk', 180);
                $productId = $existing['id_product'] ?? $this->products->insert($data);
                if (! $productId || ($existing && ! $this->products->update($productId, $data))) {
                    throw new RuntimeException('Product write failed.');
                }
                foreach ($files as $file) {
                    $image = $this->uploads->move($file);
                    $moved[] = $image;
                    if (! $this->images->insert(['id_product' => $productId, 'image' => $image, 'is_primary' => 0])) {
                        throw new RuntimeException('Image record write failed.');
                    }
                }
                $this->ensurePrimary((int) $productId);
            });
        } catch (PageNotFoundException $error) {
            throw $error;
        } catch (Throwable $error) {
            foreach ($moved as $image) {
                $this->uploads->remove($image);
            }
            log_message('error', 'Could not save product: {message}', ['message' => $error->getMessage()]);
            return redirect()->to(site_url(self::PATH . $form))->withInput()
                ->with('error', $files ? 'Produk dan gambar gagal disimpan. Pilih ulang gambar lalu coba lagi.' : 'Produk gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url(self::PATH))
            ->with('success', $id === null ? 'Produk berhasil ditambahkan.' : 'Produk berhasil diperbarui.');
    }

    public function updateStock(string $id): RedirectResponse
    {
        $id = catalog_id($id);
        $stock = $this->request->getPost('stock');
        $target = $this->request->getPost('from') === 'inventory' ? 'admin/inventory' : self::PATH . '/edit/' . $id;
        $redirect = redirect()->to(site_url($target));
        $this->product($id);
        if (! $this->validateData(['stock' => $stock], ['stock' => self::STOCK_RULE])) {
            return $redirect->with('error', self::STOCK_ERROR);
        }

        return $this->mutate($id, $redirect, function () use ($id, $stock): array {
            if (! $this->products->update($id, ['stock' => $stock])) {
                throw new RuntimeException('Stock update failed.');
            }
            return [];
        }, 'Stok berhasil diperbarui.', 'Stok gagal diperbarui.');
    }

    public function delete(string $id): RedirectResponse
    {
        $id = catalog_id($id);
        return $this->mutate($id, redirect()->to(site_url(self::PATH)), function () use ($id): array {
            $files = array_column($this->images->gallery($id), 'image');
            if (! $this->products->delete($id)) {
                throw new RuntimeException('Product deletion failed.', (int) $this->db->error()['code']);
            }
            return $files;
        }, 'Produk berhasil dihapus.', 'Produk gagal dihapus.');
    }

    public function primaryImage(string $id, string $imageId): RedirectResponse
    {
        $id = catalog_id($id);
        $imageId = catalog_id($imageId);
        return $this->mutate($id, redirect()->to(site_url(self::PATH . '/edit/' . $id)), function () use ($id, $imageId): array {
            $this->ownedImage($id, $imageId);
            if (! $this->images->setPrimary($id, $imageId)) {
                throw new RuntimeException('Primary image update failed.');
            }
            return [];
        }, 'Gambar utama berhasil diperbarui.', 'Gambar utama gagal diperbarui.');
    }

    public function deleteImage(string $id, string $imageId): RedirectResponse
    {
        $id = catalog_id($id);
        $imageId = catalog_id($imageId);
        return $this->mutate($id, redirect()->to(site_url(self::PATH . '/edit/' . $id)), function () use ($id, $imageId): array {
            $image = $this->ownedImage($id, $imageId);
            if (! $this->images->delete($imageId)) {
                throw new RuntimeException('Image record deletion failed.');
            }
            $this->ensurePrimary($id);
            return [$image['image']];
        }, 'Gambar berhasil dihapus.', 'Gambar gagal dihapus.');
    }

    private function mutate(int $id, RedirectResponse $redirect, callable $operation, string $success, string $failure): RedirectResponse
    {
        try {
            $files = $this->transaction($id, $operation);
        } catch (PageNotFoundException $error) {
            throw $error;
        } catch (Throwable $error) {
            log_message('error', 'Product operation failed: {message}', ['message' => $error->getMessage()]);
            return $redirect->with('error', (int) $error->getCode() === 1451
                ? 'Produk masih terkait dengan catatan lain dan tidak dapat dihapus.' : $failure);
        }
        $cleaned = true;
        foreach (array_unique($files) as $image) {
            if (! $this->images->where('image', $image)->first() && ! $this->uploads->remove($image)) {
                $cleaned = false;
            }
        }

        return $cleaned ? $redirect->with('success', $success)
            : $redirect->with('error', 'Data telah dihapus, tetapi file gambar gagal dibersihkan.');
    }

    private function transaction(?int $id, callable $operation): mixed
    {
        if (! $this->db->transBegin()) {
            throw new RuntimeException('Product transaction could not start.');
        }
        try {
            // Lock the parent before reading or changing its gallery.
            $product = $id === null ? null : ($this->products->lock($id) ?? throw PageNotFoundException::forPageNotFound());
            $result = $operation($product);
            if (! $this->db->transStatus() || ! $this->db->transCommit()) {
                throw new RuntimeException('Product transaction failed.', (int) $this->db->error()['code']);
            }
            return $result;
        } catch (Throwable $error) {
            $this->db->transRollback();
            throw $error;
        }
    }

    private function product(int $id): array
    {
        return $this->products->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function ownedImage(int $id, int $imageId): array
    {
        return $this->images->where('id_product', $id)->find($imageId) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function ensurePrimary(int $id): void
    {
        $gallery = $this->images->gallery($id);
        if ($gallery && count(array_filter($gallery, static fn (array $image): bool => (int) $image['is_primary'] === 1)) !== 1
            && ! $this->images->setPrimary($id, (int) $gallery[0]['id_image'])) {
            throw new RuntimeException('Primary image fallback failed.');
        }
    }

    private function rule(string $rules, string $message): array
    {
        $names = array_map(static fn (string $rule): string => explode('[', $rule, 2)[0], explode('|', $rules));
        return ['rules' => $rules, 'errors' => array_fill_keys($names, $message)];
    }
}
