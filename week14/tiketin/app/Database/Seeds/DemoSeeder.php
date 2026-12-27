<?php

namespace App\Database\Seeds;

use App\Models\TiketinStore;
use CodeIgniter\Database\Seeder;
use RuntimeException;

class DemoSeeder extends Seeder
{
    public function run()
    {
        $password = config('Tiketin')->demoPassword;
        if (!in_array(ENVIRONMENT, ['development', 'testing'], true) || strlen($password) < 12) {
            throw new RuntimeException('Demo membutuhkan lingkungan lokal dan tiketin.demoPassword minimal 12 karakter.');
        }
        $store = new TiketinStore($this->db);
        $store->transaction(function () use ($store, $password) {
            $now = date('Y-m-d H:i:s');
            $users = [];
            foreach ($store->table('roles')->get()->getResultArray() as $role) {
                $email = $role['role_name'] . '@tiketin.test';
                $users[$role['role_name']] = $this->ensure($store, 'users', ['email' => $email], [
                    'name' => $role['description'] . ' Demo',
                    'role_id' => $role['id'],
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
            $catalog = [
                'Seminar dan Workshop' => [
                    'Loka Desain: Studio Poster', 'Kelas Web Surabaya', 'Sore Belajar Fotografi',
                ],
                'Konser dan Pertunjukan' => [
                    'Jazz di Halaman', 'Panggung Indie Surabaya', 'Orkestra Senja',
                ],
                'Kegiatan Pendidikan' => [
                    'Pekan Kampus Terbuka', 'Forum Data Nusantara', 'Kelas Karier Kreatif',
                ],
                'Festival dan Pameran' => [
                    'Pasar Rupa Surabaya', 'Festival Budaya Pesisir', 'Pameran Karya Digital',
                ],
                'Kegiatan Komunitas' => [
                    'Temu Komunitas Koding', 'Jelajah Kota Lama', 'Ruang Temu Pendiri',
                ],
            ];
            $index = 0;
            foreach ($catalog as $category => $names) {
                $categoryId = $this->ensure($store, 'event_categories', ['category_name' => $category], ['description' => '']);
                foreach ($names as $name) {
                    $index++;
                    $day = 7 + $index * 3;
                    $slug = 'demo-' . url_title($name, '-', true);
                    $poster = 'assets/images/events/' . $slug . '.webp';
                    $event = $this->ensure($store, 'events', ['slug' => $slug], [
                        'category_id' => $categoryId,
                        'organizer_id' => $users['organizer'],
                        'event_name' => $name,
                        'description' => "Event demonstrasi. Ikuti sesi $name bersama pegiat lokal Surabaya. Pintu dibuka 30 menit sebelum acara.",
                        'poster' => $poster,
                        'event_date' => date('Y-m-d', strtotime("+$day days")),
                        'start_time' => '16:00:00',
                        'end_time' => '19:00:00',
                        'venue' => ['Ruang Karya', 'Pendopo Sore', 'Balai Kota Lama'][$index % 3],
                        'address' => 'Surabaya, Jawa Timur',
                        'status' => $index === 15 ? 'draft' : 'published',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $legacyPoster = 'assets/images/poster-' . intdiv($index - 1, 3) . '.svg';
                    $store->table('events')->where(['id' => $event, 'poster' => $legacyPoster])
                        ->update(['poster' => $poster, 'updated_at' => $now]);
                    foreach (['Regular' => 75000, 'VIP' => 250000, 'Early Bird' => 50000] as $label => $price) {
                        $this->ensure($store, 'ticket_categories', ['event_id' => $event, 'ticket_name' => $label], [
                            'price' => $price,
                            'quota' => $label === 'Early Bird' && $index === 1 ? 0 : 80,
                            'max_per_order' => 5,
                            'sale_start' => date('Y-m-d H:i:s', strtotime($label === 'VIP' && $index === 2 ? '+2 days' : '-4 days')),
                            'sale_end' => date('Y-m-d H:i:s', strtotime($label === 'Early Bird' && $index === 3 ? '-1 day' : "+$day days")),
                        ]);
                    }
                    if ($index % 3 === 1) {
                        $this->ensure($store, 'event_officers', ['event_id' => $event, 'officer_id' => $users['officer']], ['assigned_at' => $now]);
                    }
                }
            }
        });
    }

    private function ensure(TiketinStore $store, string $table, array $key, array $data): int
    {
        $existing = $store->table($table)->where($key)->get()->getRowArray();
        return $existing ? (int) $existing['id'] : $store->insert($table, $key + $data);
    }
}
