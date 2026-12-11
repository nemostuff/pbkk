<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ExpandTeaCatalog extends Migration
{
    public function up()
    {
        $this->db->transException(true)->transStart();
        foreach (explode(';', file_get_contents(APPPATH . 'Database/catalog_expanded.sql')) as $query) {
            if (trim($query) !== '') {
                $this->db->query($query);
            }
        }
        $this->db->transComplete();
    }

    public function down()
    {
        // Keep catalog rows that an admin may have edited or a customer has ordered.
    }
}
