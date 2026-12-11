<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTeaCreations extends Migration
{
    public function up()
    {
        $this->db->transException(true)->transStart();
        foreach (explode(';', file_get_contents(APPPATH . 'Database/catalog_tea_creations.sql')) as $query) {
            if (trim($query) !== '') {
                $this->db->query($query);
            }
        }
        $this->db->transComplete();
    }

    public function down()
    {
        // These items may have been edited or purchased after seeding.
    }
}
