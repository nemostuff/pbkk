<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTiketin extends Migration
{
    public function up()
    {
        $schema = file_get_contents(ROOTPATH . 'docs/database-schema.sql');
        foreach (array_filter(array_map('trim', explode(';', $schema))) as $statement) {
            $this->db->query($statement);
        }
    }

    public function down()
    {
        foreach (['app_settings', 'event_officers', 'activity_logs', 'payment_logs', 'check_ins', 'e_tickets',
            'payments', 'booking_items', 'bookings', 'ticket_categories', 'events', 'event_categories', 'users', 'roles'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
