<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProducts extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS products (
            id_product INT AUTO_INCREMENT PRIMARY KEY,
            id_category INT NOT NULL,
            name VARCHAR(150) NOT NULL,
            slug VARCHAR(180) NOT NULL UNIQUE,
            description TEXT,
            price DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK (price >= 0),
            stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
            status ENUM('tersedia','tidak_tersedia') NOT NULL DEFAULT 'tersedia',
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            CONSTRAINT fk_product_category FOREIGN KEY (id_category)
                REFERENCES categories (id_category) ON UPDATE CASCADE ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    public function down()
    {
        throw new \RuntimeException('Rollback is disabled to preserve catalog data.');
    }
}
