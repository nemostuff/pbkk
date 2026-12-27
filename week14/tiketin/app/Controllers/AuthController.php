<?php

namespace App\Controllers;

use CodeIgniter\Database\Exceptions\DatabaseException;

class AuthController extends PortalController
{
    public function login()
    {
        return view('auth/form', ['title' => 'Masuk', 'register' => false]);
    }

    public function register()
    {
        return view('auth/form', ['title' => 'Daftar', 'register' => true]);
    }

    public function processLogin()
    {
        $email = strtolower($this->post('email'));
        $password = $this->request->getPost('password');
        $throttler = service('throttler');
        $ip = $this->request->getIPAddress();
        if (!$throttler->check('login-ip-' . hash('sha256', $ip), 30, 300)
            || !$throttler->check('login-user-' . hash('sha256', $ip . '|' . $email), 6, 300)) {
            return $this->response->setStatusCode(429)->setBody('Terlalu banyak percobaan. Coba lagi beberapa menit.');
        }
        $user = $this->store->userQuery()->where('u.email', $email)->get()->getRowArray();
        $hash = $user['password'] ?? '$2y$10$abcdefghijklmnopqrstuu8VQSo0vookW5HkYTuZcJSBHnMFgWOIu';
        if (!is_string($password) || strlen($password) > 72 || !password_verify($password, $hash)
            || !$user || $user['status'] !== 'active') {
            return $this->go('login', 'Email atau kata sandi tidak sesuai.', 'error');
        }
        session()->regenerate(true);
        $next = session('return_path');
        session()->remove('return_path');
        session()->set([
            'user_id' => (int) $user['id'], 'role' => $user['role_name'],
            'display_name' => $user['name'], 'auth_version' => (int) $user['auth_version'],
        ]);
        $this->store->audit((int) $user['id'], 'login', 'Masuk ke akun');
        return $this->go($user['role_name'] === 'customer' && is_string($next)
            && preg_match('~^customer/checkout/[a-z0-9-]+$~D', $next)
                ? $next : $user['role_name'] . '/dashboard');
    }

    public function processRegister()
    {
        $data = $this->accountData();
        $password = $this->password();
        if (!$data || !$password) {
            return $this->go('register', 'Periksa nama, email, telepon, dan konfirmasi kata sandi (8–72 karakter).', 'error');
        }
        $role = $this->store->table('roles')->where('role_name', 'customer')->get()->getRowArray();
        try {
            $this->store->insert('users', $data + [
                'role_id' => $role['id'], 'password' => password_hash($password, PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (DatabaseException $exception) {
            if ((int) $exception->getCode() !== 1062) {
                throw $exception;
            }
            return $this->go('register', 'Email sudah terdaftar.', 'error');
        }
        return $this->go('login', 'Akun berhasil dibuat. Silakan masuk.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('/'));
    }

    public function profile()
    {
        $id = (int) session('user_id');
        $user = $this->store->find('users', $id);
        $logs = $this->store->table('activity_logs')->where('user_id', $id)->orderBy('id', 'DESC')->get(10)->getResultArray();
        return view('customer/profile', compact('user', 'logs') + ['title' => 'Profil']);
    }

    public function updateProfile()
    {
        $data = $this->accountData();
        $user = $this->store->find('users', (int) session('user_id'));
        $current = $this->request->getPost('current_password');
        if (!$data || !is_string($current) || !password_verify($current, $user['password'])) {
            return $this->back('Periksa data profil dan kata sandi saat ini.');
        }
        if ($this->request->getPost('password') !== '') {
            $password = $this->password();
            if (!$password) {
                return $this->back('Periksa konfirmasi dan panjang kata sandi baru.');
            }
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        if (isset($data['password']) || $data['email'] !== $user['email']) {
            $data['auth_version'] = (int) $user['auth_version'] + 1;
        }
        try {
            $this->store->update('users', (int) $user['id'], $data);
        } catch (DatabaseException $exception) {
            if ((int) $exception->getCode() !== 1062) {
                throw $exception;
            }
            return $this->back('Email sudah terdaftar.');
        }
        session()->set('auth_version', $data['auth_version'] ?? (int) $user['auth_version']);
        $this->store->audit((int) $user['id'], 'profile', 'Profil diperbarui');
        return $this->go('customer/profile', 'Profil disimpan.');
    }

    private function accountData(): ?array
    {
        $name = $this->post('name');
        $email = strtolower($this->post('email'));
        $phone = $this->post('phone');
        if ($name === '' || mb_strlen($name) > 120 || strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || ($phone !== '' && !preg_match('/^\+?[0-9 ()-]{7,23}$/D', $phone))) {
            return null;
        }
        return ['name' => $name, 'email' => $email, 'phone' => $phone ?: null, 'updated_at' => date('Y-m-d H:i:s')];
    }

    private function password(): ?string
    {
        $password = $this->request->getPost('password');
        if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")
            || $password !== $this->request->getPost('confirmation')) {
            return null;
        }
        return $password;
    }
}
