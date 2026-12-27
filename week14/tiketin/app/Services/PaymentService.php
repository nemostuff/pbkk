<?php

namespace App\Services;

use App\Models\TiketinStore;
use CodeIgniter\Database\Exceptions\DatabaseException;
use DomainException;

class PaymentService
{
    public const METHODS = ['va' => 'Virtual Account', 'qris' => 'QRIS', 'ewallet' => 'E-wallet', 'transfer' => 'Transfer bank'];
    private BookingService $bookings;

    public function __construct(
        private TiketinStore $store = new TiketinStore(),
        private PaymentProvider $provider = new PaymentSimulator(),
    ) {
        $this->bookings = new BookingService($store);
    }

    public function create(string $code, int $userId, string $method): void
    {
        if (!$this->provider->enabled() || !isset(self::METHODS[$method])) {
            throw new DomainException('Metode pembayaran tidak tersedia.');
        }
        $this->bookings->expireDue(userId: $userId);
        $found = $this->store->table('bookings')->where(['booking_code' => $code, 'user_id' => $userId])->get()->getRowArray();
        if (!$found) {
            throw new DomainException('Pemesanan tidak ditemukan.');
        }
        $available = $this->store->transaction(function () use ($found, $userId, $method) {
            $booking = $this->store->lock('bookings', (int) $found['id']);
            if ($this->bookings->expireLocked($booking) || $booking['status'] !== 'Pending') {
                return false;
            }
            $this->store->insert('payments', [
                'booking_id' => $booking['id'], 'payment_reference' => $this->provider->reference(),
                'payment_method' => $method, 'amount' => $booking['total_amount'], 'created_at' => date('Y-m-d H:i:s'),
            ]);
            $this->store->audit($userId, 'payment_attempt', $booking['booking_code']);
            return true;
        });
        if (!$available) {
            throw new DomainException('Pemesanan tidak dapat dibayar.');
        }
    }

    public function callback(string $body, string $signature): array
    {
        if (!$this->provider->enabled()) {
            return [503, 'provider_disabled'];
        }
        if (strlen($body) > 4096 || !$this->provider->verifies($body, $signature)) {
            $this->log(null, null, 'sha256:' . hash('sha256', $body), false, 'invalid_signature');
            return [401, 'invalid_signature'];
        }
        $data = json_decode($body, true);
        $eventId = $data['event_id'] ?? null;
        $reference = $data['reference'] ?? null;
        $amount = $data['amount'] ?? null;
        $status = $data['status'] ?? null;
        if (!is_string($eventId) || !preg_match('/^[a-f0-9]{64}$/D', $eventId)
            || !is_string($reference) || !preg_match('/^SIM-[A-F0-9]{32}$/D', $reference)
            || !is_string($amount) || !preg_match('/^(0|[1-9][0-9]{0,15})$/D', $amount)
            || !in_array($status, ['Paid', 'Failed', 'Expired', 'Refunded'], true) || ($data['currency'] ?? null) !== 'IDR') {
            $this->log(null, null, $body, true, 'invalid_payload');
            return [422, 'invalid_payload'];
        }
        $found = $this->store->table('payments')->where('payment_reference', $reference)->get()->getRowArray();
        if (!$found || (string) $found['amount'] !== $amount) {
            $this->log($found['id'] ?? null, null, $body, true, 'reference_or_amount_mismatch');
            return [422, 'reference_or_amount_mismatch'];
        }
        try {
            return $this->store->transaction(function () use ($found, $eventId, $body, $status) {
                $booking = $this->store->lock('bookings', (int) $found['booking_id']);
                $previous = $this->store->table('payment_logs')->where('gateway_event_id', $eventId)->get()->getRowArray();
                if ($previous) {
                    return $this->duplicate($previous, $body);
                }
                if ($this->bookings->expireLocked($booking)) {
                    $booking['status'] = 'Expired';
                }
                $payment = $this->store->lock('payments', (int) $found['id']);
                $outcome = $this->apply($payment, $booking, $status);
                $this->log($payment['id'], $eventId, $body, true, $outcome);
                return [$outcome === 'invalid_transition' ? 409 : 200, $outcome];
            });
        } catch (DatabaseException $exception) {
            if ((int) $exception->getCode() === 1062) {
                $previous = $this->store->table('payment_logs')->where('gateway_event_id', $eventId)->get()->getRowArray();
                if ($previous) {
                    return $this->duplicate($previous, $body);
                }
            }
            throw $exception;
        }
    }

    private function duplicate(array $log, string $body): array
    {
        if ($log['payload'] !== $body) {
            return [409, 'event_id_conflict'];
        }
        return $log['outcome'] === 'invalid_transition' ? [409, 'invalid_transition'] : [200, 'duplicate'];
    }

    private function apply(array $payment, array $booking, string $status): string
    {
        $id = (int) $payment['id'];
        $current = $payment['payment_status'];
        if ($current === $status) {
            return 'unchanged';
        }
        if ($status === 'Paid' && in_array($current, ['Pending', 'Expired'], true)) {
            $data = ['payment_status' => 'Paid', 'paid_at' => date('Y-m-d H:i:s')];
            if ($booking['status'] !== 'Pending' || $current !== 'Pending') {
                $reason = $booking['status'] === 'Paid' ? 'duplicate_payment' : 'late_payment';
                $this->store->update('payments', $id, $data + ['reconciliation' => $reason]);
                return $reason;
            }
            $items = $this->bookings->items((int) $booking['id']);
            $this->bookings->moveStock($items, true);
            $this->store->update('payments', $id, $data + ['settled_booking_id' => $booking['id']]);
            $this->store->update('bookings', (int) $booking['id'], ['status' => 'Paid']);
            (new TicketService($this->store))->issue($items);
            return 'settled';
        }
        if ($status === 'Refunded' && $current === 'Paid') {
            $this->store->update('payments', $id, ['payment_status' => 'Refunded',
                'reconciliation' => $payment['reconciliation'] ? 'refund_recorded' : null]);
            if ($payment['settled_booking_id']) {
                $this->store->update('bookings', (int) $booking['id'], ['status' => 'Refunded']);
                $ids = array_column($this->bookings->items((int) $booking['id']), 'id');
                if ($ids) {
                    $this->store->table('e_tickets')->whereIn('booking_item_id', $ids)->where('status', 'Valid')
                        ->update(['status' => 'Cancelled']);
                }
            }
            return 'refund_recorded';
        }
        if ($current === 'Pending' && in_array($status, ['Failed', 'Expired'], true)) {
            $this->store->update('payments', $id, ['payment_status' => $status]);
            return strtolower($status);
        }
        return 'invalid_transition';
    }

    private function log(?int $paymentId, ?string $eventId, string $payload, bool $verified, string $outcome): void
    {
        $this->store->insert('payment_logs', [
            'payment_id' => $paymentId, 'gateway_event_id' => $eventId,
            'payload' => $payload, 'signature_valid' => $verified, 'outcome' => $outcome,
            'processed_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
