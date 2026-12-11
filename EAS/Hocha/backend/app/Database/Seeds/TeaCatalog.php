<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TeaCatalog extends Seeder
{
    public function run()
    {
        foreach (explode(';', file_get_contents(APPPATH . 'Database/catalog.sql')) as $query) {
            if (trim($query) !== '') {
                $this->db->query($query);
            }
        }
    }
}
