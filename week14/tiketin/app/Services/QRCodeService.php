<?php

namespace App\Services;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class QRCodeService
{
    public function image(string $token): string
    {
        return (new PngWriter())->write(new QrCode($token, size: 300, margin: 24))->getDataUri();
    }
}
