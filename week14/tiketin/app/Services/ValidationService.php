<?php

namespace App\Services;

use App\Models\TiketinStore;

class ValidationService
{
    public function __construct(private TiketinStore $store = new TiketinStore())
    {
    }

    public function checkIn(array $actor, int $eventId, string $value): array
    {
        return $this->store->transaction(function () use ($actor, $eventId, $value) {
            if (!$this->store->lock('events', $eventId)
                || $this->store->eventsFor($actor)->where('e.id', $eventId)->countAllResults() !== 1) {
                return ['message' => 'Akses Ditolak', 'success' => false, 'status' => 403];
            }
            $field = preg_match('/^[a-f0-9]{64}$/D', $value) ? 'et.qr_token' : 'et.ticket_code';
            $found = $this->store->table('e_tickets et')->select('et.id, bi.booking_id')
                ->join('booking_items bi', 'bi.id=et.booking_item_id')->where($field, $value)->get()->getRowArray();
            if (!$found) {
                return ['message' => 'Tiket Tidak Ditemukan', 'success' => false, 'status' => 404];
            }
            $booking = $this->store->lock('bookings', (int) $found['booking_id']);
            $ticket = $this->store->lock('e_tickets', (int) $found['id']);
            $error = match (true) {
                (int) $booking['event_id'] !== $eventId => 'Tiket Tidak Sesuai Event',
                $ticket['status'] === 'Used' => 'Tiket Sudah Digunakan',
                $ticket['status'] === 'Cancelled' => 'Tiket Dibatalkan',
                $booking['status'] !== 'Paid' => 'Tiket Belum Dibayar',
                $ticket['status'] !== 'Valid' => 'Tiket Tidak Valid',
                default => null,
            };
            if ($error) {
                return ['message' => $error, 'success' => false, 'status' => 409];
            }
            $this->store->update('e_tickets', (int) $ticket['id'], ['status' => 'Used']);
            $this->store->insert('check_ins', [
                'e_ticket_id' => $ticket['id'], 'officer_id' => $actor['id'], 'checkin_time' => date('Y-m-d H:i:s'),
            ]);
            $this->store->audit($actor['id'], 'check_in', $ticket['ticket_code']);
            return ['message' => 'Tiket Valid', 'success' => true, 'status' => 200,
                'attendee' => $ticket['attendee_name'], 'code' => $ticket['ticket_code']];
        });
    }
}
