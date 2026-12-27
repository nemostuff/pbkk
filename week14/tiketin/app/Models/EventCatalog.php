<?php

namespace App\Models;

class EventCatalog extends TiketinStore
{
    public function publicEvents()
    {
        $now = $this->db->escape(date('Y-m-d H:i:s'));
        $stock = $this->saleCondition($now) . " AND TIMESTAMP(e.event_date, e.start_time) > $now";
        return $this->table('events e')->join('event_categories c', 'c.id = e.category_id')
            ->join('users u', 'u.id = e.organizer_id')
            ->select('e.*, c.category_name, u.name AS organizer_name')
            ->select("(SELECT MIN(t.price) FROM ticket_categories t WHERE t.event_id = e.id AND $stock) AS starting_price", false)
            ->select("(SELECT SUM(t.quota-t.reserved_qty-t.sold_qty) FROM ticket_categories t WHERE t.event_id = e.id AND $stock) AS available", false)
            ->select("(SELECT COALESCE(SUM(bi.quantity),0) FROM bookings b JOIN booking_items bi ON bi.booking_id=b.id WHERE b.event_id=e.id AND b.status='Paid') AS verified_sales", false)
            ->where('e.status', 'published');
    }

    public function filterPrice($builder, int $price): void
    {
        $now = $this->db->escape(date('Y-m-d H:i:s'));
        $offers = $this->table('ticket_categories t')->select('t.event_id')
            ->where($this->saleCondition($now), null, false)->where('t.price <=', $price);
        $builder->whereIn('e.id', $offers)->where("TIMESTAMP(e.event_date, e.start_time) > $now", null, false);
    }

    private function saleCondition(string $now): string
    {
        return "t.status = 'active' AND t.quota > t.reserved_qty + t.sold_qty AND t.sale_start <= $now AND t.sale_end > $now";
    }

    public function categories(): array
    {
        return $this->table('event_categories')->orderBy('id')->get()->getResultArray();
    }

    public function publicCategories(): array
    {
        $published = $this->table('events')->select('category_id')
            ->where('status', 'published')->where('event_date >=', date('Y-m-d'));
        return $this->table('event_categories')->whereIn('id', $published)->orderBy('id')->get()->getResultArray();
    }

    public function tickets(int $event): array
    {
        return $this->table('ticket_categories')->where('event_id', $event)->where('status', 'active')->orderBy('price')->get()->getResultArray();
    }
}
