<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductImageModel extends Model
{
    protected $table = 'product_images';
    protected $primaryKey = 'id_image';
    protected $returnType = 'array';
    protected $allowedFields = ['id_product', 'image', 'is_primary'];
    protected $useTimestamps = true;
    protected $updatedField = '';

    public function gallery(int $productId): array
    {
        return $this->where('id_product', $productId)->orderBy('is_primary', 'DESC')->orderBy('id_image')->findAll();
    }

    public function setPrimary(int $productId, int $imageId): bool
    {
        return $this->builder()->where('id_product', $productId)->update(['is_primary' => 0])
            && $this->update($imageId, ['is_primary' => 1]);
    }
}
