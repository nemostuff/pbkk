<?php

namespace App\Libraries;

use DomainException;

class Orders
{
    public const DELIVERY_FEE = 8000;

    public const FULFILLMENT_LABELS = [
        'pickup' => 'Ambil sendiri (pickup)',
        'delivery' => 'Diantar ojek online',
    ];

    public const LABELS = [
        'pending' => 'Menunggu',
        'preparing' => 'Sedang diproses',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public const NEXT = [
        'pending' => ['preparing'],
        'preparing' => ['completed'],
    ];

    public static function create(int $user, array $cart, array $input): int
    {
        if (!$cart) {
            throw new DomainException('Keranjang masih kosong.');
        }

        $db = db_connect();
        $db->transException(true)->transBegin();
        try {
            $db->query('SELECT id FROM users WHERE id = ? FOR UPDATE', [$user]);
            $locked = $db->table('carts')->where('user_id', $user)->get()->getResultArray();
            if (array_map('intval', array_column($locked, 'quantity', 'menu_item_id')) != $cart) {
                throw new DomainException('Keranjang berubah. Silakan periksa kembali.');
            }
            $keys = array_keys($cart);
            $placeholders = implode(',', array_fill(0, count($keys), '?'));
            $menus = $db->query("SELECT id, name, price, active FROM menu_items WHERE id IN ($placeholders) FOR UPDATE", $keys)->getResultArray();
            if (count($menus) !== count($keys) || in_array(0, array_column($menus, 'active'))) {
                throw new DomainException('Ada menu yang sudah tidak tersedia. Perbarui keranjang.');
            }

            $rows = [];
            $subtotal = 0;
            foreach ($menus as $menu) {
                $qty = $cart[$menu['id']];
                $subtotal += $qty * (int) $menu['price'];
                $rows[] = [
                    'menu_item_id' => $menu['id'],
                    'item_name' => $menu['name'],
                    'unit_price' => $menu['price'],
                    'quantity' => $qty,
                ];
            }

            if ($subtotal !== (int) $input['shown_subtotal']) {
                throw new DomainException('Harga menu berubah. Periksa kembali total keranjang.');
            }
            $fee = $input['fulfillment'] === 'delivery' ? self::DELIVERY_FEE : 0;
            $now = date('Y-m-d H:i:s');
            $db->table('orders')->insert([
                'user_id' => $user,
                'status' => 'pending',
                'fulfillment' => $input['fulfillment'],
                'recipient' => trim($input['recipient']),
                'phone' => trim($input['phone']),
                'address' => $fee ? trim($input['address']) : null,
                'notes' => trim($input['notes'] ?? ''),
                'subtotal' => $subtotal,
                'delivery_fee' => $fee,
                'total' => $subtotal + $fee,
                'created_at' => $now,
            ]);
            $id = (int) $db->insertID();
            foreach ($rows as &$row) {
                $row['order_id'] = $id;
            }
            unset($row);
            $db->table('order_items')->insertBatch($rows);
            $db->table('order_status_history')->insert(['order_id' => $id, 'actor_id' => $user, 'status' => 'pending', 'created_at' => $now]);
            $db->table('carts')->where('user_id', $user)->delete();
            if (!$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Gagal menyimpan pesanan.');
            }
            return $id;
        } catch (\Throwable $error) {
            $db->transRollback();
            throw $error;
        }
    }

    public static function change(int $id, array $actor, string $to): void
    {
        $db = db_connect();
        $db->transException(true)->transBegin();
        try {
            $order = $db->query('SELECT user_id, status, paid_at FROM orders WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            $allowed = $order && ($actor['role'] === 'admin'
                ? $order['paid_at'] && in_array($to, self::NEXT[$order['status']] ?? [], true)
                : (int) $order['user_id'] === (int) $actor['id'] && $order['status'] === 'pending' && $to === 'cancelled');
            if (!$allowed) {
                throw new DomainException('Perubahan status tidak tersedia untuk pesanan ini.');
            }

            $now = date('Y-m-d H:i:s');
            $db->table('orders')->where('id', $id)->update(['status' => $to, 'completed_at' => $to === 'completed' ? $now : null]);
            $db->table('order_status_history')->insert(['order_id' => $id, 'actor_id' => $actor['id'], 'status' => $to, 'created_at' => $now]);
            if (!$db->transStatus() || !$db->transCommit()) {
                throw new \RuntimeException('Gagal menyimpan status.');
            }
        } catch (\Throwable $error) {
            $db->transRollback();
            throw $error;
        }
    }
}
