<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RefreshTeaDescriptions extends Migration
{
    public function up()
    {
        $this->db->transException(true)->transStart();
        foreach (explode(';', file_get_contents(APPPATH . 'Database/catalog_description_refresh.sql')) as $query) {
            if (trim($query) !== '') {
                $this->db->query($query);
            }
        }
        $this->db->transComplete();
    }

    public function down()
    {
        // The new descriptions may have been edited by an admin.
    }
}
