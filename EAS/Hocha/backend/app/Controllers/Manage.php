<?php

namespace App\Controllers;

use App\Libraries\Orders;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;

class Manage extends FoodController
{
    private const TABLES = ['menu' => 'menu_items', 'kategori' => 'categories'];

    private function table(string $type): string
    {
        return self::TABLES[$type] ?? throw PageNotFoundException::forPageNotFound();
    }

    public function dashboard()
    {
        $db = db_connect();
        $today = date('Y-m-d');
        $revenue = $db->table('orders')->selectSum('total')->where('status', 'completed')->get()->getRowArray();
        $bestseller = $db->table('order_items i')->select('i.item_name, SUM(i.quantity) AS units')
            ->join('orders o', 'o.id = i.order_id')->where('o.status', 'completed')->groupBy('i.item_name')
            ->orderBy('units', 'DESC')->orderBy('i.item_name')->get(5)->getResultArray();
        $counts = [
            'Pesanan hari ini' => $db->table('orders')->where('created_at >=', $today)->countAllResults(),
            'Menunggu' => $db->table('orders')->where('status', 'pending')->countAllResults(),
            'Pendapatan selesai' => 'Rp' . number_format((int) $revenue['total'], 0, ',', '.'),
            'Menu tersedia' => $db->table('menu_items')->where('active', 1)->countAllResults(),
        ];
        $orders = $db->table('orders')->orderBy('id', 'DESC')->get(8)->getResultArray();
        return $this->page('dashboard', 'Dashboard', compact('counts', 'orders', 'bestseller'));
    }

    public function categories()
    {
        $query = db_connect()->table('categories c')->select('c.*, (SELECT COUNT(*) FROM menu_items m WHERE m.category_id = c.id) AS item_count', false)->orderBy('c.id');
        $rows = $this->paginateQuery($query);
        return $this->page('inventory', 'Kategori', ['type' => 'kategori', 'rows' => $rows]);
    }

    public function menus()
    {
        $query = db_connect()->table('menu_items m')->select('m.*, c.name AS category')
            ->join('categories c', 'c.id = m.category_id')->orderBy('m.id');
        $rows = $this->paginateQuery($query);
        return $this->page('inventory', 'Menu', ['type' => 'menu', 'rows' => $rows]);
    }

    public function edit(string $type, int $id = 0)
    {
        $db = db_connect();
        $table = $this->table($type);
        $row = $id ? $db->table($table)->where('id', $id)->get()->getRowArray() : [];
        if ($row === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        $categories = $db->table('categories')->orderBy('name')->get()->getResultArray();
        $title = ($id ? 'Edit ' : 'Tambah ') . $type;
        return $this->page('inventory_form', $title, compact('row', 'type', 'categories'));
    }

    public function save(string $type)
    {
        $table = $this->table($type);
        $db = db_connect();
        $id = filter_var($this->request->getPost('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($id === false || ($id && !$db->table($table)->where('id', $id)->countAllResults())) {
            throw PageNotFoundException::forPageNotFound();
        }
        $form = "admin/$type/" . ($id ? "$id/edit" : 'baru');
        $rules = ['name' => 'required|min_length[2]|max_length[80]', 'description' => 'permit_empty|max_length[250]'];
        if ($type === 'menu') {
            $rules += [
                'category_id' => 'required|is_natural_no_zero',
                'price' => 'required|is_natural_no_zero|less_than_equal_to[10000000]',
                'active' => 'required|in_list[0,1]',
            ];
            $rules['description'] = 'required|min_length[3]|max_length[250]';
        }
        if (!$this->check($rules)) {
            return $this->invalid($form);
        }
        $data = array_intersect_key($this->request->getPost(), $rules);
        $data['name'] = trim($data['name']);
        $data['description'] = trim($data['description'] ?? '');
        $upload = null;
        $uploadStoredInDb = false;
        if ($type === 'menu') {
            if (!$db->table('categories')->where('id', $data['category_id'])->countAllResults()) {
                return $this->backWith($form, 'Pilih kategori yang tersedia.');
            }
            $file = $this->request->getFile('image');
            if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                $info = $file->isValid() ? @getimagesize($file->getTempName()) : false;
                if (!$info || !isset($extensions[$info['mime']]) || $file->getSize() > 3 * 1024 * 1024 || max($info[0], $info[1]) > 5000) {
                    return redirect()->to(site_url($form))->withInput()->with('error', 'Unggah JPG, PNG, atau WebP maksimal 3 MB dan 5.000 piksel per sisi.');
                }
                $upload = bin2hex(random_bytes(16)) . '.' . $extensions[$info['mime']];
                if (filter_var(getenv('VERCEL'), FILTER_VALIDATE_BOOLEAN)) {
                    $bytes = file_get_contents($file->getTempName());
                    if ($bytes === false) {
                        return redirect()->to(site_url($form))->withInput()->with('error', 'Gagal membaca file gambar yang diunggah.');
                    }
                    $db->table('uploaded_files')->insert([
                        'filename'  => $upload,
                        'mime_type' => $info['mime'],
                        'data'      => $bytes,
                    ]);
                    $uploadStoredInDb = true;
                } else {
                    $file->move(WRITEPATH . 'uploads', $upload);
                }
                $data['image'] = 'upload/' . $upload;
            }
        }

        try {
            if ($id) {
                $db->table($table)->where('id', $id)->update($data);
            } else {
                $db->table($table)->insert($data);
            }
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $error) {
            if ($upload) {
                if ($uploadStoredInDb) {
                    $db->table('uploaded_files')->where('filename', $upload)->delete();
                } elseif (is_file(WRITEPATH . 'uploads/' . $upload)) {
                    unlink(WRITEPATH . 'uploads/' . $upload);
                }
            }
            return match ((int) $error->getCode()) {
                1062 => $this->backWith($form, 'Nama tersebut sudah digunakan.'),
                1452 => $this->backWith($form, 'Kategori sudah tidak tersedia.'),
                default => throw $error,
            };
        }
        return $this->backWith("admin/$type", 'Perubahan disimpan.', 'success');
    }

    public function delete(string $type, int $id)
    {
        $table = $this->table($type);
        try {
            db_connect()->table($table)->where('id', $id)->delete();
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $error) {
            if ((int) $error->getCode() !== 1451) {
                throw $error;
            }
            return $this->backWith("admin/$type", 'Pindahkan atau hapus menu dalam kategori ini terlebih dahulu.');
        }
        return $this->backWith("admin/$type", 'Data dihapus.', 'success');
    }

    public function orders()
    {
        $status = $this->request->getGet('status');
        $status = is_string($status) && isset(Orders::LABELS[$status]) ? $status : '';
        $builder = db_connect()->table('orders');
        if ($status) {
            $builder->where('status', $status);
        }
        try {
            $date = $this->dateInput('tanggal', '');
        } catch (DomainException $error) {
            return $this->backWith('admin/pesanan', $error->getMessage());
        }
        if ($date) {
            $builder->where('created_at >=', $date)->where('created_at <', date('Y-m-d', strtotime($date . ' +1 day')));
        }
        $orders = $this->paginateQuery($builder->orderBy('id', 'DESC'));
        return $this->page('orders', 'Kelola pesanan', compact('orders', 'status', 'date'));
    }

    public function photo(string $name)
    {
        if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $name)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $types = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
        $path = WRITEPATH . 'uploads/' . $name;
        if (is_file($path)) {
            return $this->response->setContentType($types[pathinfo($name, PATHINFO_EXTENSION)])
                ->setHeader('Cache-Control', 'public, max-age=86400')->setBody(file_get_contents($path));
        }
        $row = db_connect()->table('uploaded_files')->select('mime_type, data')->where('filename', $name)->get()->getRowArray();
        if (!$row) {
            throw PageNotFoundException::forPageNotFound();
        }
        $mime = is_string($row['mime_type'] ?? null) && $row['mime_type'] !== ''
            ? $row['mime_type']
            : $types[pathinfo($name, PATHINFO_EXTENSION)];
        return $this->response->setContentType($mime)
            ->setHeader('Cache-Control', 'public, max-age=86400')->setBody($row['data']);
    }

    public function users()
    {
        $query = db_connect()->table('users')->select('id, name, email, role, created_at')->orderBy('id', 'DESC');
        return $this->page('users', 'Pengguna', ['users' => $this->paginateQuery($query)]);
    }

    public function editUser(int $id)
    {
        $user = db_connect()->table('users')->select('id, name, email, phone, address, role')->where(['id' => $id, 'role' => 'customer'])->get()->getRowArray();
        if (!$user) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->page('profile', 'Edit pelanggan', ['profile' => $user, 'managed' => true]);
    }

    public function saveUser(int $id)
    {
        if (!$this->check(['name' => 'required|min_length[2]|max_length[80]', 'phone' => ['required', 'regex_match[/^\+?[0-9]{8,15}$/]'], 'address' => 'required|min_length[10]|max_length[255]'])) {
            return $this->invalid("admin/pengguna/$id/edit");
        }
        $data = array_map('trim', array_intersect_key($this->request->getPost(), array_flip(['name', 'phone', 'address'])));
        db_connect()->table('users')->where(['id' => $id, 'role' => 'customer'])->update($data);
        return $this->backWith('admin/pengguna', 'Data pelanggan diperbarui.', 'success');
    }

    public function status(int $id)
    {
        $next = $this->request->getPost('status');
        if (!is_string($next)) {
            return $this->backWith("pesanan/$id", 'Status tidak valid.');
        }
        try {
            Orders::change($id, session('account'), $next);
        } catch (DomainException $error) {
            return $this->backWith("pesanan/$id", $error->getMessage());
        }
        return $this->backWith("pesanan/$id", 'Status diperbarui.', 'success');
    }

    private function reportData(): array
    {
        $from = $this->dateInput('dari', date('Y-m-01'));
        $to = $this->dateInput('sampai', date('Y-m-d'));
        if ($from > $to) {
            throw new DomainException('Tanggal awal harus mendahului tanggal akhir.');
        }
        $until = date('Y-m-d', strtotime($to . ' +1 day'));
        $builder = db_connect()->table('orders')->where('status', 'completed')
            ->where('completed_at >=', $from)->where('completed_at <', $until);
        $summary = (clone $builder)->select('COUNT(*) AS orders, COALESCE(SUM(subtotal), 0) AS subtotal, COALESCE(SUM(delivery_fee), 0) AS delivery, COALESCE(SUM(total), 0) AS total')->get()->getRowArray();
        $rows = $builder->orderBy('completed_at', 'DESC')->get()->getResultArray();

        return compact('from', 'to', 'summary', 'rows');
    }

    private function dateInput(string $key, string $fallback): string
    {
        $value = $this->request->getGet($key);
        if ($value === null || $value === '') {
            return $fallback;
        }
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
            throw new DomainException('Format tanggal tidak valid.');
        }
        [$year, $month, $day] = array_map('intval', explode('-', $value));
        if ($year < 2000 || $year > 2099 || !checkdate($month, $day, $year)) {
            throw new DomainException('Tanggal tidak valid.');
        }
        return $value;
    }

    public function report()
    {
        try {
            return $this->page('report', 'Laporan transaksi', $this->reportData());
        } catch (DomainException $error) {
            return $this->backWith('admin/laporan', $error->getMessage());
        }
    }

    public function csv()
    {
        try {
            $report = $this->reportData();
        } catch (DomainException $error) {
            return $this->backWith('admin/laporan', $error->getMessage());
        }
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, ['Pesanan', 'Waktu Selesai (WIB)', 'Jenis', 'Subtotal', 'Ongkir', 'Total'], ',', '"', '');
        foreach ($report['rows'] as $order) {
            fputcsv($stream, ['HC-' . str_pad((string) $order['id'], 5, '0', STR_PAD_LEFT), $order['completed_at'], Orders::FULFILLMENT_LABELS[$order['fulfillment']], $order['subtotal'], $order['delivery_fee'], $order['total']], ',', '"', '');
        }
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return $this->response->download('hocha-' . $report['from'] . '-' . $report['to'] . '.csv', "\xEF\xBB\xBF" . $csv)->setContentType('text/csv');
    }
}
