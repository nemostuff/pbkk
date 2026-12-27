<?php

use App\Models\TiketinStore;
use App\Services\BookingService;
use App\Services\PaymentService;
use App\Services\PaymentSimulator;
use App\Services\QRCodeService;
use App\Services\ReportService;
use CodeIgniter\Test\CIUnitTestCase;

final class BookingFlowTest extends CIUnitTestCase
{
    private TiketinStore $store;
    private BookingService $bookings;
    private PaymentService $payments;
    private int $customer;
    private int $officer;
    private int $event;
    private int $ticket;

    protected function setUp(): void
    {
        parent::setUp();
        if (getenv('TIKETIN_TEST_MODE') !== '1' || config('Database')->default['database'] !== 'db_tiketin_test') {
            $this->markTestSkipped('Requires migrated and seeded db_tiketin_test.');
        }
        $this->store = new TiketinStore(db_connect('default', false));
        $this->bookings = new BookingService($this->store);
        $this->payments = new PaymentService($this->store);
        $this->customer = $this->user('customer');
        $this->officer = $this->user('officer');
        $this->event = $this->store->insert('events', [
            'organizer_id' => $this->user('organizer'), 'category_id' => 1, 'event_name' => 'Fixture integration',
            'slug' => 'fixture-' . bin2hex(random_bytes(8)), 'description' => 'Test only',
            'event_date' => date('Y-m-d', strtotime('+2 days')), 'start_time' => '10:00:00', 'end_time' => '12:00:00',
            'venue' => 'Test', 'address' => 'Surabaya', 'status' => 'published',
            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->ticket = $this->store->insert('ticket_categories', [
            'event_id' => $this->event, 'ticket_name' => 'Regular', 'quota' => 1, 'price' => 75000,
            'max_per_order' => 2, 'sale_start' => date('Y-m-d H:i:s', strtotime('-1 day')),
            'sale_end' => date('Y-m-d H:i:s', strtotime('+1 day')),
        ]);
        $this->store->insert('event_officers', ['event_id' => $this->event, 'officer_id' => $this->officer, 'assigned_at' => date('Y-m-d H:i:s')]);
    }

    public function testTc17OversizedQuantityIsRejected(): void
    {
        $this->expectException(DomainException::class);
        $this->bookings->quote($this->event, [$this->ticket => 2], [$this->ticket => [$this->person(), $this->person()]]);
    }

    public function testTc18FutureSaleCannotBeBooked(): void
    {
        $this->store->update('ticket_categories', $this->ticket, ['sale_start' => date('Y-m-d H:i:s', strtotime('+1 hour'))]);
        $this->expectException(DomainException::class);
        $this->quote();
    }

    public function testTc19IndependentProcessesCannotOversell(): void
    {
        $payload = ['user' => $this->customer, 'event' => $this->event, 'ticket' => $this->ticket, 'quote' => $this->quote(), 'person' => $this->person()];
        $result = $this->race(['reserve', $payload], ['reserve', $payload]);
        sort($result);
        $this->assertSame(['booked', 'rejected'], $result);
        $this->assertSame(1, (int) $this->store->find('ticket_categories', $this->ticket)['reserved_qty']);
        $this->assertSame(1, $this->store->table('bookings')->where('event_id', $this->event)->countAllResults());
    }

    public function testTc20AndTc21ServerPricesAndReservation(): void
    {
        $code = $this->reserve();
        $row = $this->store->table('bookings')->where('booking_code', $code)->get()->getRowArray();
        $this->assertSame(75000, (int) $row['subtotal']);
        $this->assertSame(80000, (int) $row['total_amount']);
        $this->assertSame(1, (int) $this->store->find('ticket_categories', $this->ticket)['reserved_qty']);
        $altered = $this->bookings->items((int) $row['id'])[0];
        $this->assertSame(75000, (int) $altered['unit_price']);
    }

    public function testTc22ExpiryReleasesOnlyOnce(): void
    {
        $booking = $this->booking();
        $this->setExpired($booking);
        $this->assertSame(1, $this->bookings->expireDue($this->event));
        $this->assertSame(0, $this->bookings->expireDue($this->event));
        $this->assertSame('Expired', $this->store->find('bookings', (int) $booking['id'])['status']);
        $this->assertSame(0, (int) $this->store->find('ticket_categories', $this->ticket)['reserved_qty']);
    }

    public function testTc24FailureAndSecondAttempt(): void
    {
        $booking = $this->booking();
        $failed = $this->attempt($booking);
        $this->assertSame([200, 'failed'], $this->deliver($failed, 'Failed'));
        $this->assertSame('Pending', $this->store->find('bookings', (int) $booking['id'])['status']);
        $this->assertSame('Failed', $this->store->find('payments', (int) $failed['id'])['payment_status']);
        $this->assertSame([200, 'settled'], $this->deliver($this->attempt($booking), 'Paid'));
    }

    public function testTc28ConcurrentLatePaymentRequiresReconciliation(): void
    {
        $booking = $this->booking();
        $payment = $this->attempt($booking);
        [$body, $signature] = (new PaymentSimulator())->callback($payment, 'Paid');
        $this->setExpired($booking);
        $this->race(['expire', ['event' => $this->event]], ['callback', compact('body', 'signature')]);
        $this->assertSame('Expired', $this->store->find('bookings', (int) $booking['id'])['status']);
        $result = $this->store->find('payments', (int) $payment['id']);
        $this->assertSame('late_payment', $result['reconciliation']);
        $this->assertNull($result['settled_booking_id']);
        $stock = $this->store->find('ticket_categories', $this->ticket);
        $this->assertSame(0, (int) $stock['reserved_qty']);
        $this->assertSame(0, (int) $stock['sold_qty']);
        $this->assertNull($this->issued());
    }

    public function testTc40ConcurrentCheckInAllowsOneSuccess(): void
    {
        $booking = $this->booking();
        $this->assertSame([200, 'settled'], $this->deliver($this->attempt($booking), 'Paid'));
        $ticket = $this->issued();
        $payload = ['event' => $this->event, 'officer' => $this->officer, 'token' => $ticket['qr_token']];
        $result = $this->race(['check-in', $payload], ['check-in', $payload]);
        sort($result);
        $this->assertSame(['Tiket Sudah Digunakan', 'Tiket Valid'], $result);
        $this->assertSame(1, $this->store->table('check_ins')->where('e_ticket_id', $ticket['id'])->countAllResults());
        $this->assertSame('Used', $this->issued()['status']);
    }

    public function testTc43RevenueMatchesSettledPaymentAndExcludesRefund(): void
    {
        helper('tiketin');
        $actor = ['id' => $this->user('admin'), 'role_name' => 'admin'];
        $service = new ReportService($this->store);
        $booking = $this->booking();
        $unused = $this->attempt($booking);
        $payment = $this->attempt($booking);
        $this->assertSame([200, 'settled'], $this->deliver($payment, 'Paid'));
        $this->assertSame([200, 'duplicate_payment'], $this->deliver($unused, 'Paid'));
        [, $revenue] = $service->dataset($actor, 'revenue', ['event' => (string) $this->event]);
        $this->assertSame(80000, (int) $revenue[0]['revenue']);
        [, $sales] = $service->dataset($actor, 'sales', ['event' => (string) $this->event]);
        $this->assertSame(1, (int) $sales[0]['quantity']);
        $expected = $this->store->db->query("SELECT SUM(amount) AS total FROM payments WHERE payment_status='Paid' AND settled_booking_id IS NOT NULL")
            ->getRowArray()['total'];
        $this->assertSame(rupiah($expected), $service->dashboard($actor)['stats']['Pendapatan terverifikasi']);
        $this->assertSame([200, 'refund_recorded'], $this->deliver($payment, 'Refunded'));
        [, $revenue] = $service->dataset($actor, 'revenue', ['event' => (string) $this->event]);
        $this->assertSame([], $revenue);
        $this->assertSame('Cancelled', $this->issued()['status']);
    }

    public function testQrImageIsPng(): void
    {
        $image = (new QRCodeService())->image(bin2hex(random_bytes(32)));
        $this->assertStringStartsWith('data:image/png;base64,', $image);
        $png = base64_decode(substr($image, strlen('data:image/png;base64,')), true);
        $this->assertStringStartsWith("\x89PNG\r\n\x1a\n", $png);
        $this->assertGreaterThan(300, getimagesizefromstring($png)[0]);
    }

    private function user(string $role): int
    {
        return (int) $this->store->userQuery()->where('u.email', "$role@tiketin.test")->get()->getRowArray()['id'];
    }

    private function person(): array
    {
        return ['name' => 'Peserta Fixture', 'email' => 'participant@tiketin.test'];
    }

    private function quote(): array
    {
        return $this->bookings->quote($this->event, [$this->ticket => 1], [$this->ticket => [$this->person()]]);
    }

    private function reserve(): string
    {
        return $this->bookings->reserve($this->customer, $this->event, [$this->ticket => 1], [$this->ticket => [$this->person()]], $this->quote());
    }

    private function booking(): array
    {
        return $this->store->table('bookings')->where('booking_code', $this->reserve())->get()->getRowArray();
    }

    private function attempt(array $booking): array
    {
        $this->payments->create($booking['booking_code'], $this->customer, 'va');
        return $this->store->table('payments')->where('booking_id', $booking['id'])->orderBy('id', 'DESC')->get()->getRowArray();
    }

    private function deliver(array $payment, string $status): array
    {
        return $this->payments->callback(...(new PaymentSimulator())->callback($payment, $status));
    }

    private function setExpired(array $booking): void
    {
        $this->store->update('bookings', (int) $booking['id'], ['expired_at' => date('Y-m-d H:i:s', strtotime('-1 minute'))]);
    }

    private function issued(): ?array
    {
        return $this->store->table('e_tickets et')->select('et.*')->join('booking_items bi', 'bi.id=et.booking_item_id')
            ->join('bookings b', 'b.id=bi.booking_id')->where('b.event_id', $this->event)->get()->getRowArray();
    }

    private function race(array ...$operations): array
    {
        $children = [];
        foreach ($operations as [$action, $payload]) {
            $command = [PHP_BINARY, ROOTPATH . 'tests/integration/worker.php', $action, base64_encode(json_encode($payload, JSON_THROW_ON_ERROR))];
            $process = proc_open($command, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, ROOTPATH);
            $this->assertIsResource($process);
            $children[] = [$process, $pipes];
        }
        foreach ($children as [, $pipes]) {
            $this->assertSame('ready', trim((string) fgets($pipes[1])));
        }
        foreach ($children as [, $pipes]) {
            fwrite($pipes[0], "go\n");
            fclose($pipes[0]);
        }
        $results = [];
        foreach ($children as [$process, $pipes]) {
            $results[] = json_decode(stream_get_contents($pipes[1]), true, flags: JSON_THROW_ON_ERROR);
            $error = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $this->assertSame(0, proc_close($process), $error);
        }
        return $results;
    }
}
