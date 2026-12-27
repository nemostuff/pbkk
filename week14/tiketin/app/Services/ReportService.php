<?php

namespace App\Services;

use App\Models\TiketinStore;
use CodeIgniter\Database\BaseBuilder;

class ReportService
{
    public const TYPES = [
        'events' => 'Daftar Event', 'sales' => 'Penjualan Tiket', 'payments' => 'Transaksi Pembayaran',
        'revenue' => 'Pendapatan per Event', 'categories' => 'Penjualan per Kategori Tiket',
        'participants' => 'Daftar Peserta', 'attendance' => 'Kehadiran Peserta',
    ];

    public function __construct(private TiketinStore $store = new TiketinStore())
    {
    }

    public function bookings(array $actor): BaseBuilder
    {
        return $this->store->eventsFor($actor)->join('bookings b', 'b.event_id=e.id');
    }

    public function payments(array $actor): BaseBuilder
    {
        return $this->bookings($actor)->join('payments p', 'p.booking_id=b.id');
    }

    public function sold(array $actor): BaseBuilder
    {
        return $this->bookings($actor)->join('booking_items bi', 'bi.booking_id=b.id')
            ->join('ticket_categories t', 't.id=bi.ticket_category_id')->where('b.status', 'Paid');
    }

    public function attendance(array $actor): BaseBuilder
    {
        return $this->bookings($actor)->join('booking_items bi', 'bi.booking_id=b.id')
            ->join('ticket_categories t', 't.id=bi.ticket_category_id')
            ->join('e_tickets et', 'et.booking_item_id=bi.id')->join('check_ins ci', 'ci.e_ticket_id=et.id', 'left');
    }

    public function dataset(array $actor, string $type, array $filters): array
    {
        switch ($type) {
            case 'sales':
            case 'categories':
                $builder = $this->sold($actor)->join('payments p', 'p.settled_booking_id=b.id')->where('p.payment_status', 'Paid');
                if ($type === 'categories') {
                    $fields = ['event_name' => 'Event', 'ticket_name' => 'Kategori tiket', 'quantity' => 'Tiket', 'subtotal' => 'Subtotal (Rp)'];
                    $builder->select('e.event_name, t.ticket_name, SUM(bi.quantity) AS quantity, SUM(bi.subtotal) AS subtotal')
                        ->groupBy(['e.id', 'e.event_name', 't.id', 't.ticket_name']);
                } else {
                    $fields = ['event_name' => 'Event', 'booking_code' => 'Kode', 'ticket_name' => 'Kategori tiket',
                        'quantity' => 'Tiket', 'subtotal' => 'Subtotal (Rp)', 'paid_at' => 'Dibayar (WIB)'];
                    $builder->select('e.event_name, b.booking_code, t.ticket_name, bi.quantity, bi.subtotal, p.paid_at');
                }
                $date = 'p.paid_at';
                break;
            case 'payments':
            case 'revenue':
                $builder = $this->payments($actor);
                if ($type === 'revenue') {
                    $fields = ['event_name' => 'Event', 'revenue' => 'Pendapatan terverifikasi (Rp)'];
                    $builder->select('e.event_name, SUM(p.amount) AS revenue')->where('p.payment_status', 'Paid')
                        ->where('p.settled_booking_id IS NOT NULL')->groupBy(['e.id', 'e.event_name']);
                    $date = 'p.paid_at';
                } else {
                    $fields = ['event_name' => 'Event', 'booking_code' => 'Kode', 'payment_reference' => 'Referensi',
                        'payment_method' => 'Metode', 'payment_status' => 'Status', 'amount' => 'Nominal (Rp)',
                        'created_at' => 'Dibuat (WIB)', 'reconciliation' => 'Rekonsiliasi'];
                    $builder->select('e.event_name, b.booking_code, p.payment_reference, p.payment_method, p.payment_status, p.amount, p.created_at, p.reconciliation');
                    $date = 'p.created_at';
                }
                break;
            case 'participants':
            case 'attendance':
                $fields = ['event_name' => 'Event', 'ticket_name' => 'Kategori tiket', 'ticket_code' => 'Kode tiket',
                    'attendee_name' => 'Peserta', 'attendee_email' => 'Email', 'status' => 'Status tiket', 'checkin_time' => 'Check-in (WIB)'];
                $builder = $this->attendance($actor)->join('payments p', 'p.settled_booking_id=b.id', 'left')
                    ->select('e.event_name, t.ticket_name, et.ticket_code, et.attendee_name, et.attendee_email, et.status, ci.checkin_time');
                $date = $type === 'attendance' && ($filters['attendance'] ?? '') === 'present' ? 'ci.checkin_time' : 'e.event_date';
                break;
            default:
                $fields = ['event_name' => 'Event', 'category_name' => 'Kategori', 'event_date' => 'Tanggal',
                    'venue' => 'Lokasi', 'status' => 'Publikasi'];
                $builder = $this->store->eventsFor($actor)->join('event_categories ec', 'ec.id=e.category_id')
                    ->select('e.event_name, ec.category_name, e.event_date, e.venue, e.status');
                $date = 'e.event_date';
        }
        foreach (['event' => 'e.id', 'category' => 'e.category_id'] as $key => $column) {
            if (ctype_digit($filters[$key] ?? '')) {
                $builder->where($column, $filters[$key]);
            }
        }
        foreach (['from' => '>=', 'to' => '<'] as $key => $operator) {
            $value = $filters[$key] ?? '';
            $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
            if ($parsed && $parsed->format('Y-m-d') === $value) {
                $builder->where("$date $operator", $key === 'to' ? $parsed->modify('+1 day')->format('Y-m-d') : $value);
            }
        }
        if ($type !== 'events' && in_array($filters['payment'] ?? '', ['Pending', 'Paid', 'Failed', 'Expired', 'Refunded'], true)) {
            $builder->where('p.payment_status', $filters['payment']);
        }
        if (ctype_digit($filters['ticket'] ?? '')) {
            if (in_array($type, ['payments', 'revenue', 'events'], true)) {
                $category = $this->store->table('ticket_categories')->select('event_id')->where('id', $filters['ticket']);
                if ($type === 'events') {
                    $builder->whereIn('e.id', $category);
                } else {
                    $builder->whereIn('b.id', $this->store->table('booking_items')->select('booking_id')->where('ticket_category_id', $filters['ticket']));
                }
            } else {
                $builder->where('t.id', $filters['ticket']);
            }
        }
        if (in_array($type, ['attendance', 'participants'], true)) {
            if (($filters['attendance'] ?? '') === 'present') {
                $builder->where('ci.id IS NOT NULL');
            } elseif (($filters['attendance'] ?? '') === 'absent') {
                $builder->where('ci.id IS NULL')->where('et.status', 'Valid');
            }
        }
        $rows = $builder->orderBy('e.event_name')->get()->getResultArray();
        return [$fields, $rows];
    }

    public function dashboard(array $actor): array
    {
        $inventory = $this->store->eventsFor($actor)->join('ticket_categories t', 't.event_id=e.id')
            ->select('SUM(t.quota) AS quota, SUM(t.reserved_qty) AS reserved, SUM(t.sold_qty) AS sold, SUM(t.quota-t.sold_qty-t.reserved_qty) AS available')
            ->get()->getRowArray();
        $verified = $this->payments($actor)->where('p.payment_status', 'Paid')->where('p.settled_booking_id IS NOT NULL');
        $revenue = (clone $verified)->selectSum('p.amount', 'total')->get()->getRowArray()['total'];
        $stats = [
            'Total event' => $this->store->eventsFor($actor)->countAllResults(),
            'Event terbit' => $this->store->eventsFor($actor)->where('e.status', 'published')->countAllResults(),
            'Kuota' => (int) $inventory['quota'], 'Direservasi' => (int) $inventory['reserved'],
            'Tiket terjual' => (int) $inventory['sold'], 'Sisa kapasitas' => (int) $inventory['available'],
            'Pesanan menunggu' => $this->bookings($actor)->where('b.status', 'Pending')->countAllResults(),
            'Pesanan lunas' => $this->bookings($actor)->where('b.status', 'Paid')->countAllResults(),
            'Pendapatan terverifikasi' => rupiah($revenue),
            'Check-in berhasil' => $this->attendance($actor)->where('ci.id IS NOT NULL')->countAllResults(),
        ];
        if ($actor['role_name'] === 'admin') {
            $stats['Total pengguna'] = $this->store->table('users')->countAllResults();
        }
        $sales = $this->sold($actor)->join('payments p', 'p.settled_booking_id=b.id');
        $charts = [
            'Tiket terjual per hari' => (clone $sales)->select('DATE(p.paid_at) AS label, SUM(bi.quantity) AS total')
                ->groupBy('DATE(p.paid_at)', false)->orderBy('label')->get()->getResultArray(),
            'Pendapatan terverifikasi per hari' => $verified->select('DATE(p.paid_at) AS label, SUM(p.amount) AS total')
                ->groupBy('DATE(p.paid_at)', false)->orderBy('label')->get()->getResultArray(),
            'Penjualan menurut kategori event' => $sales->join('event_categories ec', 'ec.id=e.category_id')
                ->select('ec.category_name AS label, SUM(bi.quantity) AS total')->groupBy('ec.category_name')->get()->getResultArray(),
            'Status pesanan' => $this->bookings($actor)->select('b.status AS label, COUNT(b.id) AS total')
                ->groupBy('b.status')->get()->getResultArray(),
        ];
        $popular = $this->sold($actor)->select('e.event_name, SUM(bi.quantity) AS total')->groupBy(['e.id', 'e.event_name'])
            ->orderBy('total', 'DESC')->get(5)->getResultArray();
        $upcoming = $this->store->eventsFor($actor)->select('e.event_name, e.event_date')
            ->where('e.event_date >=', date('Y-m-d'))->where('e.status', 'published')->orderBy('e.event_date')->get(5)->getResultArray();
        $recent = $this->bookings($actor)->select('b.booking_code, e.event_name, b.status')->orderBy('b.id', 'DESC')->get(5)->getResultArray();
        $checkIns = $this->attendance($actor)->select('et.attendee_name, e.event_name, ci.checkin_time')
            ->where('ci.id IS NOT NULL')->orderBy('ci.id', 'DESC')->get(5)->getResultArray();
        return compact('stats', 'charts', 'popular', 'upcoming', 'recent', 'checkIns');
    }
}
