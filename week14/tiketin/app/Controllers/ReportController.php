<?php

namespace App\Controllers;

use App\Services\BookingService;
use App\Services\PaymentSimulator;
use App\Services\ReportService;
use CodeIgniter\Exceptions\PageNotFoundException;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends PortalController
{
    public function dashboard()
    {
        $this->expireManaged();
        return view('management/dashboard', (new ReportService())->dashboard($this->actor()) + ['title' => 'Dashboard']);
    }

    public function bookings()
    {
        $this->expireManaged();
        $rows = (new ReportService())->bookings($this->actor())->select('b.*, e.event_name, u.name')
            ->join('users u', 'u.id=b.user_id')->orderBy('b.id', 'DESC')->get()->getResultArray();
        return view('management/transactions', ['title' => 'Pemesanan', 'rows' => $rows, 'payments' => false, 'simulation' => false]);
    }

    public function payments()
    {
        $this->expireManaged();
        $rows = (new ReportService())->payments($this->actor())->select('p.*, b.booking_code, b.status AS booking_status, e.event_name')
            ->orderBy('p.id', 'DESC')->get()->getResultArray();
        return view('management/transactions', ['title' => 'Pembayaran', 'rows' => $rows,
            'payments' => true, 'simulation' => (new PaymentSimulator())->enabled()]);
    }

    public function participants()
    {
        return $this->report('participants');
    }

    public function index()
    {
        return $this->report($this->get('type') ?: 'events');
    }

    public function export(string $format)
    {
        if (!in_array($format, ['pdf', 'xlsx'], true)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $type = $this->get('type') ?: 'events';
        $data = $this->reportData($type);
        if ($format === 'pdf') {
            $pdf = new Dompdf();
            $pdf->loadHtml(view('pdf/report', $data), 'UTF-8');
            $pdf->setPaper('a4', 'landscape');
            $pdf->render();
            $content = $pdf->output();
        } else {
            $book = new Spreadsheet();
            $sheet = $book->getActiveSheet();
            $sheet->fromArray(array_values($data['fields']));
            foreach ($data['rows'] as $index => $row) {
                foreach (array_keys($data['fields']) as $column => $field) {
                    $numeric = in_array($field, ['quantity', 'subtotal', 'revenue', 'amount'], true);
                    $sheet->setCellValueExplicit([$column + 1, $index + 2], $numeric ? (int) $row[$field] : (string) ($row[$field] ?? ''),
                        $numeric ? DataType::TYPE_NUMERIC : DataType::TYPE_STRING);
                }
            }
            foreach ($data['totals'] as $label => $value) {
                $sheet->fromArray([$label, $value], null, 'A' . ($sheet->getHighestRow() + 1));
            }
            $sheet->freezePane('A2');
            $temporary = tempnam(WRITEPATH . 'cache', 'report-');
            try {
                (new Xlsx($book))->save($temporary);
                $content = file_get_contents($temporary);
            } finally {
                unlink($temporary);
                $book->disconnectWorksheets();
            }
        }
        return $this->response->download("tiketin-$type.$format", $content, true);
    }

    private function report(string $type)
    {
        $events = $this->store->eventsFor($this->actor())->select('e.id, e.event_name, e.category_id')->orderBy('e.event_name')->get()->getResultArray();
        $tickets = $events ? $this->store->table('ticket_categories')->select('id, event_id, ticket_name')
            ->whereIn('event_id', array_column($events, 'id'))->orderBy('ticket_name')->get()->getResultArray() : [];
        $categories = $this->store->table('event_categories')->orderBy('category_name')->get()->getResultArray();
        return view('management/report', $this->reportData($type) + compact('events', 'tickets', 'categories'));
    }

    private function reportData(string $type): array
    {
        $title = ReportService::TYPES[$type] ?? throw PageNotFoundException::forPageNotFound();
        $filters = ['type' => $type];
        foreach (['event', 'category', 'from', 'to', 'payment', 'ticket', 'attendance'] as $key) {
            $filters[$key] = $this->get($key);
        }
        [$fields, $rows] = (new ReportService())->dataset($this->actor(), $type, $filters);
        $totals = ['Jumlah baris' => count($rows)];
        foreach (['quantity' => 'Jumlah tiket', 'subtotal' => 'Subtotal tiket (Rp)', 'revenue' => 'Total pendapatan (Rp)'] as $field => $label) {
            if (isset($fields[$field])) {
                $totals[$label] = array_sum(array_column($rows, $field));
            }
        }
        if ($type === 'attendance') {
            $totals['Hadir'] = count(array_filter(array_column($rows, 'checkin_time')));
        }
        return compact('title', 'filters', 'fields', 'rows', 'totals');
    }

    private function expireManaged(): void
    {
        $booking = new BookingService();
        if (session('role') === 'admin') {
            $booking->expireDue();
            return;
        }
        $events = $this->store->eventsFor($this->actor())->select('e.id')->get()->getResultArray();
        foreach ($events as $event) {
            $booking->expireDue((int) $event['id']);
        }
    }
}
