<?php

namespace App\Commands;

use App\Services\BookingService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ExpireBookings extends BaseCommand
{
    protected $group = 'TIKETIN';
    protected $name = 'bookings:expire';
    protected $description = 'Lepas stok pemesanan yang melewati tenggat pembayaran.';

    public function run(array $params)
    {
        CLI::write('Pemesanan kedaluwarsa: ' . (new BookingService())->expireDue());
    }
}
