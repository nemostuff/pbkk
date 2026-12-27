<?php

namespace App\Services;

use App\Models\TiketinStore;
use DomainException;
use LogicException;

class BookingService
{
    public function __construct(private TiketinStore $store = new TiketinStore())
    {
    }

    public static function remaining(array $ticket): int
    {
        return (int) $ticket['quota'] - $ticket['reserved_qty'] - $ticket['sold_qty'];
    }

    public static function availability(array $ticket, string $now, bool $eventEnded = false): string
    {
        return match (true) {
            $ticket['status'] !== 'active', $eventEnded, $now >= $ticket['sale_end'] => 'Penjualan Berakhir',
            $now < $ticket['sale_start'] => 'Penjualan Belum Dibuka',
            self::remaining($ticket) <= 0 => 'Tiket Habis',
            default => 'Tiket Tersedia',
        };
    }

    public function quote(int $eventId, array $quantities, array $attendees): array
    {
        return $this->buildQuote($eventId, $quantities, $attendees, false);
    }

    public function reserve(int $userId, int $eventId, array $quantities, array $attendees, array $review): string
    {
        $this->expireDue($eventId);
        return $this->store->transaction(function () use ($userId, $eventId, $quantities, $attendees, $review) {
            $quote = $this->buildQuote($eventId, $quantities, $attendees, true);
            if ($quote !== $review) {
                throw new DomainException('Harga atau rincian tiket berubah. Tinjau kembali pesanan.');
            }
            $now = date('Y-m-d H:i:s');
            $code = 'TKT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(8)));
            $bookingId = $this->store->insert('bookings', [
                'booking_code' => $code, 'user_id' => $userId, 'event_id' => $eventId, 'booking_date' => $now,
                'subtotal' => $quote['subtotal'], 'admin_fee' => $quote['fee'], 'total_amount' => $quote['total'],
                'expired_at' => date('Y-m-d H:i:s', strtotime('+' . $quote['minutes'] . ' minutes')),
            ]);
            foreach ($quote['lines'] as $line) {
                $this->store->insert('booking_items', [
                    'booking_id' => $bookingId, 'ticket_category_id' => $line['id'], 'quantity' => $line['quantity'],
                    'unit_price' => $line['price'], 'subtotal' => $line['subtotal'],
                    'attendees' => json_encode($line['attendees'], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE),
                ]);
                $this->store->db->query('UPDATE ticket_categories SET reserved_qty=reserved_qty+? WHERE id=?', [$line['quantity'], $line['id']]);
            }
            $this->store->audit($userId, 'booking_created', $code);
            return $code;
        });
    }

    public function expireDue(?int $eventId = null, ?int $userId = null): int
    {
        $query = $this->store->table('bookings')->select('id')
            ->where('status', 'Pending')->where('expired_at <=', date('Y-m-d H:i:s'));
        if ($eventId !== null) {
            $query->where('event_id', $eventId);
        }
        if ($userId !== null) {
            $query->where('user_id', $userId);
        }
        $count = 0;
        foreach ($query->orderBy('expired_at')->get()->getResultArray() as $row) {
            $count += (int) $this->store->transaction(function () use ($row) {
                $booking = $this->store->lock('bookings', (int) $row['id']);
                return $booking && $this->expireLocked($booking);
            });
        }
        return $count;
    }

    public function expireLocked(array $booking): bool
    {
        if ($booking['status'] !== 'Pending' || $booking['expired_at'] > date('Y-m-d H:i:s')) {
            return false;
        }
        $this->closeLocked($booking, 'Expired');
        return true;
    }

    public function cancel(int $id, array $actor): void
    {
        $this->store->transaction(function () use ($id, $actor) {
            $booking = $this->store->lock('bookings', $id);
            $allowed = $booking && match ($actor['role_name']) {
                'customer' => (int) $booking['user_id'] === $actor['id'],
                'admin', 'organizer' => $this->store->eventsFor($actor)->where('e.id', $booking['event_id'])->countAllResults() === 1,
                default => false,
            };
            if (!$allowed || $booking['status'] !== 'Pending') {
                throw new DomainException('Pemesanan tidak dapat dibatalkan.');
            }
            if (!$this->expireLocked($booking)) {
                $this->closeLocked($booking, 'Cancelled');
                $this->store->audit($actor['id'], 'booking_cancelled', $booking['booking_code']);
            }
        });
    }

    public function items(int $bookingId): array
    {
        return $this->store->table('booking_items bi')->select('bi.*, t.ticket_name')
            ->join('ticket_categories t', 't.id = bi.ticket_category_id')
            ->where('bi.booking_id', $bookingId)->orderBy('bi.ticket_category_id')->get()->getResultArray();
    }

    public function moveStock(array $items, bool $sold): void
    {
        foreach ($items as $line) {
            $count = (int) $line['quantity'];
            $this->store->db->query('UPDATE ticket_categories SET reserved_qty=reserved_qty-?, sold_qty=sold_qty+? WHERE id=? AND reserved_qty>=?',
                [$count, $sold ? $count : 0, $line['ticket_category_id'], $count]);
            if ($this->store->db->affectedRows() !== 1) {
                throw new LogicException('Reservasi stok tidak konsisten.');
            }
        }
    }

    private function closeLocked(array $booking, string $status): void
    {
        $this->moveStock($this->items((int) $booking['id']), false);
        $this->store->update('bookings', (int) $booking['id'], ['status' => $status]);
        $this->store->table('payments')->where(['booking_id' => $booking['id'], 'payment_status' => 'Pending'])
            ->update(['payment_status' => 'Expired']);
    }

    private function buildQuote(int $eventId, array $quantities, array $attendees, bool $lock): array
    {
        $event = $lock ? $this->store->lock('events', $eventId) : $this->store->find('events', $eventId);
        if (!$event || $event['status'] !== 'published' || $event['event_date'] . ' ' . $event['start_time'] <= date('Y-m-d H:i:s')) {
            throw new DomainException('Event ini tidak menerima pemesanan.');
        }
        $settings = $this->store->settings();
        $lines = [];
        $subtotal = 0;
        $totalTickets = 0;
        ksort($quantities, SORT_NUMERIC);
        foreach ($quantities as $id => $value) {
            if (!is_scalar($value) || !ctype_digit((string) $value) || !preg_match('/^[1-9][0-9]{0,9}$/D', (string) $id)) {
                throw new DomainException('Jumlah atau kategori tiket tidak valid.');
            }
            $quantity = (int) $value;
            if ($quantity === 0) {
                continue;
            }
            if ($quantity > 50 - $totalTickets) {
                throw new DomainException('Maksimal 50 tiket dalam satu pesanan.');
            }
            $totalTickets += $quantity;
            $ticket = $lock ? $this->store->lock('ticket_categories', (int) $id) : $this->store->find('ticket_categories', (int) $id);
            if (!$ticket || (int) $ticket['event_id'] !== $eventId
                || self::availability($ticket, date('Y-m-d H:i:s')) !== 'Tiket Tersedia'
                || $quantity > min($ticket['max_per_order'], self::remaining($ticket))) {
                throw new DomainException('Jumlah tiket melebihi batas, stok habis, atau penjualan ditutup.');
            }
            $people = $this->attendees($attendees[$id] ?? null, $quantity);
            $price = (int) $ticket['price'];
            $lineTotal = $quantity * $price;
            $subtotal += $lineTotal;
            $lines[] = ['id' => (int) $id, 'name' => $ticket['ticket_name'], 'quantity' => $quantity,
                'price' => $price, 'subtotal' => $lineTotal, 'attendees' => $people];
        }
        if (!$lines) {
            throw new DomainException('Pilih sedikitnya satu tiket.');
        }
        return ['lines' => $lines, 'subtotal' => $subtotal, 'fee' => (int) $settings['adminFee'],
            'minutes' => (int) $settings['paymentMinutes'], 'total' => $subtotal + (int) $settings['adminFee']];
    }

    private function attendees(mixed $entries, int $quantity): array
    {
        if (!is_array($entries) || count($entries) !== $quantity) {
            throw new DomainException('Isi data peserta untuk setiap tiket.');
        }
        $people = [];
        foreach ($entries as $entry) {
            $name = is_string($entry['name'] ?? null) ? trim($entry['name']) : '';
            $email = is_string($entry['email'] ?? null) ? trim($entry['email']) : '';
            if ($name === '' || mb_strlen($name) > 120 || strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new DomainException('Nama atau email peserta tidak valid.');
            }
            $people[] = ['name' => $name, 'email' => $email];
        }
        return $people;
    }
}
