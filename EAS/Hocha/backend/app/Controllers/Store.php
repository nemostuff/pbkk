<?php

namespace App\Controllers;

use App\Libraries\Orders;
use App\Libraries\CartItems;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;

class Store extends FoodController
{
    public function health()
    {
        db_connect()->query('SELECT 1');
        return $this->response->setJSON(['status' => 'ok']);
    }

    public function home()
    {
        $filters = array_intersect_key($this->request->getGet(), array_flip(['kategori', 'q', 'page']));
        if ($filters) {
            return redirect()->to(site_url('menu') . '?' . http_build_query($filters));
        }

        $db = db_connect();
        $items = $db->table('menu_items m')->select('m.*, c.name AS category')
            ->join('categories c', 'c.id = m.category_id')->where('m.active', 1)
            ->orderBy("CASE m.name WHEN 'Iced Matcha Latte' THEN 0 WHEN 'Passionfruit Oolong Fizz' THEN 1 WHEN 'Matcha Basque Cheesecake' THEN 2 ELSE 3 END", '', false)
            ->orderBy('m.id')->get(3)->getResultArray();

        $collectionImage = <<<'SQL'
            (SELECT m.image FROM menu_items m
             WHERE m.category_id = c.id AND m.active = 1
             ORDER BY m.name IN ('Strawberry Matcha', 'Yuzu Sencha Fizz', 'Earl Grey Vanilla Float', 'Hojicha Panna Cotta') DESC, m.id
             LIMIT 1) AS image
            SQL;
        $collections = $db->table('categories c')
            ->select('c.id, c.name')->select($collectionImage, false)
            ->whereIn('c.name', ['Matcha', 'Tea Fizz', 'Tea Blend & Float', 'Dessert Teh'])
            ->orderBy('c.id')->get()->getResultArray();
        $collections = array_filter($collections, static fn (array $category): bool => $category['image'] !== null);

        return $this->page('home', 'Gerai teh dan racikan', compact('items', 'collections'));
    }

    public function catalog()
    {
        $db = db_connect();
        $category = filter_var($this->request->getGet('kategori'), FILTER_VALIDATE_INT) ?: 0;
        $search = $this->request->getGet('q');
        $search = is_string($search) ? mb_substr(trim($search), 0, 80) : '';
        $builder = $db->table('menu_items m')->select('m.*, c.name AS category')
            ->join('categories c', 'c.id = m.category_id');
        if ($category) {
            $builder->where('m.category_id', $category);
        }
        if ($search !== '') {
            $builder->groupStart()->like('m.name', $search)->orLike('m.description', $search)->groupEnd();
        }

        return $this->page('catalog', 'Menu', [
            'items' => $this->paginateQuery($builder->orderBy('m.id'), 12),
            'categories' => $db->table('categories')->orderBy('id')->get()->getResultArray(),
            'selected' => $category,
            'search' => $search,
        ]);
    }

    public function item(int $id)
    {
        $item = db_connect()->table('menu_items m')->select('m.*, c.name AS category')
            ->join('categories c', 'c.id = m.category_id')->where('m.id', $id)->get()->getRowArray();
        if (!$item) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->page('item', $item['name'], compact('item'));
    }

    public function help(): string
    {
        return $this->page('help', 'Informasi pemesanan');
    }

    public function add(int $id)
    {
        if (!db_connect()->table('menu_items')->where(['id' => $id, 'active' => 1])->countAllResults()) {
            return $this->backWith('menu', 'Menu sedang tidak tersedia.');
        }

        $cart = CartItems::quantities();
        if (count($cart) >= 30 && !isset($cart[$id])) {
            return $this->backWith('keranjang', 'Keranjang memuat maksimal 30 jenis menu.');
        }
        if (($cart[$id] ?? 0) >= 20) {
            return $this->backWith('keranjang', 'Maksimal 20 porsi per menu.');
        }
        $cart[$id] = ($cart[$id] ?? 0) + 1;
        CartItems::save($cart);

        $query = http_build_query(array_filter([
            'kategori' => filter_var($this->request->getPost('kategori'), FILTER_VALIDATE_INT),
            'q' => is_string($this->request->getPost('q')) ? mb_substr($this->request->getPost('q'), 0, 80) : '',
            'page' => filter_var($this->request->getPost('page'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 2]]),
        ]));
        return redirect()->to(site_url('menu') . ($query ? '?' . $query : '') . '#menu')
            ->with('success', 'Menu ditambahkan ke keranjang.');
    }

    public function cart()
    {
        if (!session('account')) {
            session()->remove('return_to_orders');
        }
        $cart = CartItems::quantities();
        $rows = $cart ? db_connect()->table('menu_items')->whereIn('id', array_keys($cart))->get()->getResultArray() : [];
        $subtotal = 0;
        $unavailable = count($rows) !== count($cart);
        foreach ($rows as &$row) {
            $row['quantity'] = $cart[$row['id']];
            $row['line_total'] = $row['quantity'] * (int) $row['price'];
            if ($row['active']) {
                $subtotal += $row['line_total'];
            } else {
                $unavailable = true;
            }
        }
        unset($row);
        $deleted = array_diff_key($cart, array_flip(array_column($rows, 'id')));

        return $this->page('cart', 'Keranjang', compact('rows', 'subtotal', 'unavailable', 'deleted'));
    }

    public function updateCart()
    {
        $cart = CartItems::quantities();
        $qty = $this->request->getPost('quantity') ?? [];
        $remove = filter_var($this->request->getPost('remove'), FILTER_VALIDATE_INT);
        if ($remove) {
            unset($cart[$remove]);
        } else {
            if (!is_array($qty)) {
                return $this->backWith('keranjang', 'Jumlah porsi tidak valid.');
            }
            foreach ($cart as $id => $previous) {
                if (!isset($qty[$id])) {
                    continue;
                }
                $count = filter_var($qty[$id], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 20]]);
                if ($count === false) {
                    return $this->backWith('keranjang', 'Isi jumlah antara 0 dan 20.');
                }
                if ($count === 0) {
                    unset($cart[$id]);
                } else {
                    $cart[$id] = $count;
                }
            }
        }

        CartItems::save($cart);
        return $this->backWith('keranjang', 'Keranjang diperbarui.', 'success');
    }

    public function checkout()
    {
        $account = session('account');
        if (!$account || $account['role'] !== 'customer') {
            return $this->backWith('masuk', 'Masuk sebagai pelanggan untuk memesan.');
        }
        $rules = [
            'fulfillment' => 'required|in_list[pickup,delivery]',
            'recipient' => 'required|min_length[2]|max_length[80]',
            'phone' => ['required', 'regex_match[/^\+?[0-9]{8,15}$/]'],
            'notes' => 'permit_empty|max_length[250]',
            'shown_subtotal' => 'required|is_natural',
        ];
        if ($this->request->getPost('fulfillment') === 'delivery') {
            $rules['address'] = 'required|min_length[10]|max_length[255]';
        }
        if (!$this->check($rules)) {
            return $this->invalid('keranjang');
        }

        try {
            $id = Orders::create((int) $account['id'], CartItems::quantities(), $this->request->getPost());
        } catch (DomainException $error) {
            return $this->backWith('keranjang', $error->getMessage());
        }

        return redirect()->to(site_url("pesanan/$id/bayar"));
    }

    public function orders()
    {
        $account = session('account');
        if (!$account) {
            session()->set('return_to_orders', true);
            return redirect()->to(site_url('masuk'));
        }
        if ($account['role'] === 'admin') {
            return redirect()->to(site_url('admin/pesanan'));
        }
        $orders = $this->paginateQuery(db_connect()->table('orders')->where('user_id', $account['id'])->orderBy('id', 'DESC'));
        return $this->page('orders', 'Pesanan saya', compact('orders'));
    }

    public function detail(int $id)
    {
        $account = session('account');
        if (!$account) {
            return redirect()->to(site_url('masuk'));
        }

        $db = db_connect();
        $query = $db->table('orders')->where('id', $id);
        if ($account['role'] !== 'admin') {
            $query->where('user_id', $account['id']);
        }
        $order = $query->get()->getRowArray();
        if (!$order) {
            throw PageNotFoundException::forPageNotFound();
        }
        $items = $db->table('order_items')->where('order_id', $id)->orderBy('id')->get()->getResultArray();
        $history = $db->table('order_status_history')->where('order_id', $id)->orderBy('id', 'DESC')->get()->getResultArray();

        return $this->page('detail', 'Detail pesanan', compact('order', 'items', 'history'));
    }

    private function payable(int $id): array
    {
        $customer = session('account');
        if (($customer['role'] ?? '') !== 'customer') {
            throw PageNotFoundException::forPageNotFound();
        }
        $order = db_connect()->table('orders')->where(['id' => $id, 'user_id' => $customer['id']])->get()->getRowArray();
        if (!$order) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $order;
    }

    public function payment(int $id)
    {
        $order = $this->payable($id);
        if ($order['paid_at'] || $order['status'] !== 'pending') {
            return redirect()->to(site_url("pesanan/$id"));
        }
        return $this->page('payment', 'Pembayaran QR', compact('order'));
    }

    public function pay(int $id)
    {
        $order = $this->payable($id);
        if ($order['status'] !== 'pending' && !$order['paid_at']) {
            return $this->backWith("pesanan/$id", 'Pesanan tidak dapat dibayar.');
        }
        $db = db_connect();
        $db->table('orders')->where(['id' => $id, 'user_id' => $order['user_id'], 'status' => 'pending', 'paid_at' => null])
            ->update(['paid_at' => date('Y-m-d H:i:s')]);
        if (!$db->affectedRows() && !$order['paid_at']) {
            $latest = $this->payable($id);
            if (!$latest['paid_at']) {
                return $this->backWith("pesanan/$id", 'Pesanan tidak dapat dibayar.');
            }
        }
        return $this->backWith("pesanan/$id", 'Pembayaran berhasil.', 'success');
    }

    public function cancel(int $id)
    {
        $account = session('account');
        if (!$account || $account['role'] !== 'customer') {
            return $this->response->setStatusCode(403)->setBody('Akses ditolak.');
        }

        try {
            Orders::change($id, $account, 'cancelled');
        } catch (DomainException $error) {
            return $this->backWith('pesanan', $error->getMessage());
        }
        return $this->backWith("pesanan/$id", 'Pesanan dibatalkan.', 'success');
    }
}
