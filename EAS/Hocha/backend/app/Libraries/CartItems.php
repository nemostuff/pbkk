<?php

namespace App\Libraries;

class CartItems
{
    public static function quantities(): array
    {
        $account = session('account');
        if (($account['role'] ?? '') !== 'customer') {
            return session('cart') ?? [];
        }
        $rows = db_connect()->table('carts')->where('user_id', $account['id'])->get()->getResultArray();
        return array_map('intval', array_column($rows, 'quantity', 'menu_item_id'));
    }

    public static function save(array $cart): void
    {
        $account = session('account');
        if (($account['role'] ?? '') !== 'customer') {
            session()->set('cart', $cart);
            return;
        }

        self::replace((int) $account['id'], $cart);
    }

    private static function replace(int $user, array $cart): void
    {
        $db = db_connect();
        $db->transException(true)->transStart();
        $db->query('SELECT id FROM users WHERE id = ? FOR UPDATE', [$user]);
        $db->table('carts')->where('user_id', $user)->delete();
        $ids = $cart ? $db->table('menu_items')->select('id')->whereIn('id', array_keys($cart))->get()->getResultArray() : [];
        foreach ($ids as $menu) {
            $id = (int) $menu['id'];
            $db->table('carts')->insert(['user_id' => $user, 'menu_item_id' => $id, 'quantity' => $cart[$id]]);
        }
        $db->transComplete();
    }

    public static function mergeGuest(): void
    {
        $guest = session('cart') ?? [];
        if (!$guest || session('account')['role'] !== 'customer') {
            return;
        }
        $cart = self::quantities();
        foreach ($guest as $id => $quantity) {
            $cart[$id] = min(20, ($cart[$id] ?? 0) + $quantity);
        }
        self::save(array_slice($cart, 0, 30, true));
        session()->remove('cart');
    }
}
