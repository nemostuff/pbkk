<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Tiketin extends BaseConfig
{
    public int $adminFee = 5000;
    public int $paymentMinutes = 15;
    public int $posterLimitKb = 2048;
    public string $demoPassword = '';
    public string $simulatorSecret = '';
}
