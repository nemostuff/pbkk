<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CreateAdmin extends BaseCommand
{
    protected $group = 'Hocha';
    protected $name = 'hocha:admin';
    protected $description = 'Buat akun admin awal melalui HOCHA_ADMIN_EMAIL dan HOCHA_ADMIN_PASSWORD.';

    public function run(array $params)
    {
        $email = strtolower(trim((string) env('HOCHA_ADMIN_EMAIL', '')));
        $password = (string) env('HOCHA_ADMIN_PASSWORD', '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 160 || strlen($password) < 8 || strlen($password) > 72) {
            CLI::error('Isi email yang valid dan kata sandi 8–72 byte melalui environment.');
            return EXIT_ERROR;
        }
        $db = db_connect();
        $existing = $db->table('users')->where('email', $email)->get()->getRowArray();
        if ($existing) {
            if ($existing['role'] === 'admin') {
                CLI::write('Akun admin sudah tersedia.', 'green');
                return EXIT_SUCCESS;
            }
            CLI::error('Email ini sudah dipakai akun pelanggan.');
            return EXIT_ERROR;
        }
        $db->table('users')->insert([
            'name' => 'Admin Hōcha',
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        CLI::write('Akun admin dibuat.', 'green');
        return EXIT_SUCCESS;
    }
}
