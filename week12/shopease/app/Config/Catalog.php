<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Catalog extends BaseConfig
{
    public int $lowStock = 5;
    public int $imagesPerUpload = 5;
    public int $pageSize = 8;
}
