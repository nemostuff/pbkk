<?php

use App\Models\TiketinStore;
use App\Services\BookingService;
use App\Services\PaymentService;
use App\Services\ValidationService;

chdir(dirname(__DIR__, 2));
require 'vendor/codeigniter4/framework/system/Test/bootstrap.php';
if (getenv('TIKETIN_TEST_MODE') !== '1' || config('Database')->default['database'] !== 'db_tiketin_test') {
    exit(1);
}
date_default_timezone_set(config('App')->appTimezone);
$payload = json_decode(base64_decode($argv[2]), true, flags: JSON_THROW_ON_ERROR);
$store = new TiketinStore(db_connect('default', false));
$store->db->initialize();
$bookings = new BookingService($store);
echo "ready\n";
if (trim((string) fgets(STDIN)) !== 'go') {
    exit(2);
}
try {
    $result = match ($argv[1]) {
        'reserve' => $bookings->reserve($payload['user'], $payload['event'], [$payload['ticket'] => 1],
            [$payload['ticket'] => [$payload['person']]], $payload['quote']) ? 'booked' : 'rejected',
        'expire' => $bookings->expireDue($payload['event']),
        'callback' => (new PaymentService($store))->callback($payload['body'], $payload['signature']),
        'check-in' => (new ValidationService($store))->checkIn(
            ['id' => $payload['officer'], 'role_name' => 'officer'], $payload['event'], $payload['token']
        )['message'],
    };
} catch (DomainException) {
    $result = 'rejected';
}
echo json_encode($result, JSON_THROW_ON_ERROR);
