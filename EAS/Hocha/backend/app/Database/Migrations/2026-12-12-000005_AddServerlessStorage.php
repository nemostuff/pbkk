<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddServerlessStorage extends Migration
{
    public function up()
    {
        $this->db->query(
            'CREATE TABLE IF NOT EXISTS ci_sessions (
                id VARCHAR(128) NOT NULL,
                ip_address VARCHAR(45) NOT NULL,
                timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
                data BLOB NOT NULL,
                PRIMARY KEY (id),
                INDEX ci_sessions_timestamp (timestamp)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        $this->db->query(
            'CREATE TABLE IF NOT EXISTS uploaded_files (
                filename VARCHAR(64) NOT NULL PRIMARY KEY,
                mime_type VARCHAR(64) NOT NULL,
                data MEDIUMBLOB NOT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }

    public function down()
    {
        $this->forge->dropTable('uploaded_files', true);
        $this->forge->dropTable('ci_sessions', true);
    }
}
