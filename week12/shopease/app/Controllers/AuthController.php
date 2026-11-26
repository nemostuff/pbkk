<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    private const EMAIL_RULES = 'required|max_length[100]|valid_email';
    private const EMAIL_ERRORS = [
        'required' => 'Masukkan email.',
        'max_length' => 'Email maksimal 100 karakter.',
        'valid_email' => 'Masukkan alamat email yang valid.',
    ];

    // Verify unknown emails too, so both credential failures perform comparable work.
    private const DUMMY_HASH = '$2y$12$oI4WvN7AQspDfrBdh5iZKEZXNHtFNkI9lUld2NgJD7dUiz0NjMF4u';

    public function register(): ResponseInterface
    {
        return $this->signedInRedirect() ?? $this->form('register');
    }

    public function login(): ResponseInterface
    {
        return $this->signedInRedirect() ?? $this->form('login');
    }

    public function store(): ResponseInterface
    {
        if ($redirect = $this->signedInRedirect()) {
            return $redirect;
        }

        $values = [
            'name' => trim($this->posted('name')),
            'email' => strtolower(trim($this->posted('email'))),
            'phone' => trim($this->posted('phone')),
            'address' => trim($this->posted('address')),
        ];
        $password = $this->posted('password');
        $valid = $this->validateData($values + [
            'password' => $password,
            'password_confirm' => $this->posted('password_confirm'),
        ], [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => self::EMAIL_RULES,
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
            'phone' => 'permit_empty|max_length[20]',
            'address' => 'permit_empty|max_length[2000]',
        ], [
            'name' => ['required' => 'Masukkan nama lengkap.', 'min_length' => 'Nama minimal 3 karakter.', 'max_length' => 'Nama maksimal 100 karakter.'],
            'email' => self::EMAIL_ERRORS,
            'password' => ['required' => 'Masukkan kata sandi.', 'min_length' => 'Kata sandi minimal 8 karakter.'],
            'password_confirm' => ['required' => 'Ulangi kata sandi.', 'matches' => 'Konfirmasi kata sandi tidak sama.'],
            'phone' => ['max_length' => 'Nomor telepon maksimal 20 karakter.'],
            'address' => ['max_length' => 'Alamat maksimal 2.000 karakter.'],
        ]);

        $errors = $valid ? [] : $this->validator->getErrors();
        if (! isset($errors['password']) && ! $this->validPasswordBytes($password)) {
            $errors['password'] = 'Kata sandi maksimal 72 byte dan tidak boleh mengandung karakter NUL.';
        }
        if (! mb_check_encoding($values['address'], 'UTF-8') || str_contains($values['address'], "\0")) {
            $errors['address'] = 'Masukkan alamat dalam format teks yang valid.';
        }
        if ($errors !== []) {
            return $this->form('register', $values, $errors, 422);
        }

        try {
            $users = new UserModel();
            if ($users->findByEmail($values['email']) !== null) {
                return $this->duplicateEmail($values);
            }

            $saved = $users->insert([
                'name' => $values['name'],
                'email' => $values['email'],
                'phone' => $values['phone'] === '' ? null : $values['phone'],
                'address' => $values['address'] === '' ? null : $values['address'],
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'customer',
            ]);
            if ($saved === false) {
                $error = db_connect()->error();
                if ((int) $error['code'] === 1062) {
                    return $this->duplicateEmail($values);
                }
                return $this->form('register', $values, [], 503, 'Pendaftaran belum dapat diproses. Coba lagi nanti.');
            }
        } catch (DatabaseException $exception) {
            if ((int) $exception->getCode() === 1062) {
                return $this->duplicateEmail($values);
            }
            return $this->form('register', $values, [], 503, 'Pendaftaran belum dapat diproses. Coba lagi nanti.');
        }

        return redirect()->to(site_url('login'))->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function authenticate(): ResponseInterface
    {
        if ($redirect = $this->signedInRedirect()) {
            return $redirect;
        }

        $email = strtolower(trim($this->posted('email')));
        $password = $this->posted('password');
        $values = ['email' => $email];
        $ip = $this->request->getIPAddress();
        $throttler = service('throttler');
        if (! $throttler->check('login-ip-' . hash('sha256', $ip), 30, 60)
            || ! $throttler->check('login-pair-' . hash('sha256', $ip . '|' . $email), 5, 60)
        ) {
            $this->response->setHeader('Retry-After', '60');
            return $this->form('login', $values, [], 429, 'Terlalu banyak percobaan masuk. Coba lagi dalam satu menit.');
        }

        $valid = $this->validateData($values + ['password' => $password], [
            'email' => self::EMAIL_RULES,
            'password' => 'required',
        ], [
            'email' => self::EMAIL_ERRORS,
            'password' => ['required' => 'Masukkan kata sandi.'],
        ]);
        if (! $valid) {
            return $this->form('login', $values, $this->validator->getErrors(), 422);
        }
        if (! $this->validPasswordBytes($password)) {
            return $this->form('login', $values, [], 401, 'Email atau password salah.');
        }

        try {
            $user = (new UserModel())->findByEmail($email);
        } catch (DatabaseException) {
            return $this->form('login', $values, [], 503, 'Layanan masuk belum tersedia. Coba lagi nanti.');
        }

        $verified = password_verify($password, $user['password'] ?? self::DUMMY_HASH);
        if (! $verified || $user === null) {
            return $this->form('login', $values, [], 401, 'Email atau password salah.');
        }

        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'user_id' => $user['id_user'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ]);

        return $this->signedInRedirect();
    }

    public function logout(): RedirectResponse
    {
        $session = session();
        $session->destroy();

        // Start a guest session so the logout notice survives the redirect.
        $_SESSION = [];
        service('superglobals')->unsetCookie(config('Session')->cookieName);
        $session->start();

        return redirect()->to(site_url('login'))->with('success', 'Anda berhasil logout.');
    }

    private function form(string $page, array $values = [], array $errors = [], int $status = 200, ?string $error = null): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setBody(view('auth/' . $page, [
            'title' => $page === 'login' ? 'Masuk' : 'Daftar',
            'values' => $values,
            'errors' => $errors,
            'error' => $error,
        ]));
    }

    private function duplicateEmail(array $values): ResponseInterface
    {
        return $this->form('register', $values, ['email' => 'Email sudah terdaftar.'], 422);
    }

    private function signedInRedirect(): ?RedirectResponse
    {
        if (session()->get('isLoggedIn') !== true) {
            return null;
        }

        return redirect()->to(site_url(match (session()->get('role')) {
            'admin' => 'admin',
            'operator' => 'operator',
            default => '/',
        }));
    }

    private function posted(string $field): string
    {
        $value = $this->request->getPost($field);
        return is_string($value) ? $value : '';
    }

    private function validPasswordBytes(string $password): bool
    {
        return strlen($password) <= 72 && ! str_contains($password, "\0");
    }
}
