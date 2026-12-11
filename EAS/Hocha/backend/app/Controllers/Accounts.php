<?php

namespace App\Controllers;

use App\Libraries\CartItems;

class Accounts extends FoodController
{
    public function loginForm()
    {
        return $this->page('auth', 'Masuk');
    }

    public function registerForm()
    {
        return $this->page('auth', 'Daftar', ['register' => true]);
    }

    public function register()
    {
        if (!$this->check([
            'name' => 'required|min_length[2]|max_length[80]',
            'email' => 'required|valid_email|max_length[160]',
            'password' => 'required|min_length[8]|max_length[72]',
            'phone' => ['required', 'regex_match[/^\+?[0-9]{8,15}$/]'],
            'address' => 'required|min_length[10]|max_length[255]',
        ])) {
            return $this->backWith('daftar', implode(' ', $this->validator->getErrors()));
        }
        if (strlen($this->request->getPost('password')) > 72 || str_contains($this->request->getPost('password'), "\0")) {
            return $this->backWith('daftar', 'Kata sandi maksimal 72 byte dan harus berisi karakter yang valid.');
        }

        $db = db_connect();
        $email = strtolower(trim($this->request->getPost('email')));
        try {
            $db->table('users')->insert([
                'name' => trim($this->request->getPost('name')),
                'email' => $email,
                'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'role' => 'customer',
                'phone' => $this->request->getPost('phone'),
                'address' => trim($this->request->getPost('address')),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $error) {
            if ((int) $error->getCode() !== 1062) {
                throw $error;
            }
            return $this->backWith('daftar', 'Email ini sudah terdaftar.');
        }

        return $this->backWith('masuk', 'Akun dibuat. Silakan masuk.', 'success');
    }

    public function login()
    {
        if (!$this->check(['email' => 'required|valid_email|max_length[160]', 'password' => 'required|max_length[72]'])) {
            return $this->backWith('masuk', implode(' ', $this->validator->getErrors()));
        }

        $key = 'login-' . hash('sha256', $this->request->getIPAddress());
        if (!service('throttler')->check($key, 12, 60)) {
            return $this->backWith('masuk', 'Percobaan terlalu sering. Coba lagi dalam satu menit.');
        }
        $email = strtolower(trim($this->request->getPost('email')));
        $user = db_connect()->table('users')->where('email', $email)->get()->getRowArray();
        if (!$user || strlen($this->request->getPost('password')) > 72 || !password_verify($this->request->getPost('password'), $user['password_hash'])) {
            return $this->backWith('masuk', 'Email atau kata sandi salah.');
        }

        session()->regenerate(true);
        unset($user['password_hash']);
        session()->set('account', $user);
        CartItems::mergeGuest();

        $returnToOrders = session()->get('return_to_orders');
        session()->remove('return_to_orders');
        return redirect()->to(site_url($user['role'] === 'admin' ? 'admin' : ($returnToOrders ? 'pesanan' : 'keranjang')));
    }

    public function profile()
    {
        if ((session('account')['role'] ?? '') !== 'customer') {
            return redirect()->to(site_url('masuk'));
        }
        $account = session('account');
        $profile = db_connect()->table('users')->select('id, name, email, phone, address, role')
            ->where('id', $account['id'])->get()->getRowArray();
        session()->set('account', $profile);
        return $this->page('profile', 'Profil saya', ['profile' => $profile]);
    }

    public function saveProfile()
    {
        $user = session('account');
        if (($user['role'] ?? '') !== 'customer') {
            return redirect()->to(site_url('masuk'));
        }
        if (!$this->check(['name' => 'required|min_length[2]|max_length[80]', 'phone' => ['required', 'regex_match[/^\+?[0-9]{8,15}$/]'], 'address' => 'required|min_length[10]|max_length[255]'])) {
            return $this->invalid('profil');
        }
        $data = array_map('trim', array_intersect_key($this->request->getPost(), array_flip(['name', 'phone', 'address'])));
        db_connect()->table('users')->where('id', $user['id'])->update($data);
        session()->set('account', $data + $user);
        return $this->backWith('profil', 'Profil diperbarui.', 'success');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url());
    }
}
