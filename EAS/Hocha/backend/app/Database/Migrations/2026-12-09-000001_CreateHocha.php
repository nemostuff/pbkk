<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHocha extends Migration
{
    public function up()
    {
        foreach (explode(';', file_get_contents(APPPATH . 'Database/schema.sql')) as $query) {
            if (trim($query) !== '') {
                $this->db->query($query);
            }
        }
        \Config\Database::seeder()->call(\App\Database\Seeds\TeaCatalog::class);
    }

    public function down()
    {
        foreach (['order_status_history', 'order_items', 'orders', 'carts', 'menu_items', 'categories', 'users'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
