<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductImages extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS product_images (
            id_image INT AUTO_INCREMENT PRIMARY KEY,
            id_product INT NOT NULL,
            image VARCHAR(255) NOT NULL,
            is_primary TINYINT(1) DEFAULT 0,
            created_at DATETIME NULL,
            CONSTRAINT fk_image_product FOREIGN KEY (id_product)
                REFERENCES products (id_product) ON UPDATE CASCADE ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    public function down()
    {
        throw new \RuntimeException('Rollback is disabled to preserve catalog data.');
    }
}
