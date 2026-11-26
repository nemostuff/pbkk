<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;
use RuntimeException;

class DemoAccounts extends Seeder
{
    public function run()
    {
        if (! is_cli() || ENVIRONMENT !== 'development') {
            throw new RuntimeException('Demo accounts can only be seeded from the development CLI.');
        }

        $directory = WRITEPATH . '.local';
        if (! is_dir($directory) && ! mkdir($directory, 0700) && ! is_dir($directory)) {
            throw new RuntimeException('Cannot create the local credentials directory.');
        }

        $path = $directory . DIRECTORY_SEPARATOR . 'demo-accounts.txt';
        $file = fopen($path, 'x');
        if ($file === false) {
            throw new RuntimeException('The local credentials file already exists or cannot be created.');
        }
        chmod($path, 0600);

        $users = new UserModel();
        try {
            foreach (['customer', 'admin', 'operator'] as $role) {
                $email = $role . '@shopease.com';
                if ($users->findByEmail($email) !== null) {
                    CLI::write('Skipped existing account: ' . $email);
                    continue;
                }

                $password = bin2hex(random_bytes(18));
                $line = $email . "\t" . $password . PHP_EOL;
                if (fwrite($file, $line) !== strlen($line) || ! fflush($file)) {
                    throw new RuntimeException('Cannot save the generated credentials.');
                }
                if ($users->insert([
                    'name' => ucfirst($role) . ' Demo',
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'role' => $role,
                ]) === false) {
                    throw new RuntimeException('Could not insert the demo account.');
                }
            }
        } finally {
            fclose($file);
        }

        CLI::write('Generated credentials are in writable/.local/demo-accounts.txt.');
    }
}
