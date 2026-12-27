<?php

namespace App\Services;

use App\Models\TiketinStore;

class TicketService
{
    public function __construct(private TiketinStore $store = new TiketinStore())
    {
    }

    public function issue(array $items): void
    {
        foreach ($items as $item) {
            $attendees = json_decode($item['attendees'], true, flags: JSON_THROW_ON_ERROR);
            foreach ($attendees as $position => $attendee) {
                $key = ['booking_item_id' => $item['id'], 'attendee_position' => $position + 1];
                if ($this->store->table('e_tickets')->where($key)->countAllResults()) {
                    continue;
                }
                $this->store->insert('e_tickets', $key + [
                    'attendee_name' => $attendee['name'], 'attendee_email' => $attendee['email'],
                    'ticket_code' => 'ET-' . strtoupper(bin2hex(random_bytes(12))), 'qr_token' => bin2hex(random_bytes(32)),
                    'issued_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    public function owned(int $userId)
    {
        return $this->store->table('e_tickets et')->join('booking_items bi', 'bi.id=et.booking_item_id')
            ->join('bookings b', 'b.id=bi.booking_id')->join('events e', 'e.id=b.event_id')
            ->join('ticket_categories t', 't.id=bi.ticket_category_id')
            ->select('et.*, b.booking_code, e.event_name, e.poster, e.event_date, e.start_time, e.end_time, e.venue, t.ticket_name')
            ->where('b.user_id', $userId)->orderBy('et.id', 'DESC');
    }
}
