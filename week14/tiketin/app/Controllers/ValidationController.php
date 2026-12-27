<?php

namespace App\Controllers;

use App\Services\ReportService;
use App\Services\ValidationService;

class ValidationController extends PortalController
{
    public function scanner()
    {
        return $this->screen(false);
    }

    public function history()
    {
        return $this->screen(true);
    }

    public function validateTicket()
    {
        $eventId = (int) $this->post('event_id');
        $token = $this->post('token');
        $result = strlen($token) <= 64 && $token !== ''
            ? (new ValidationService())->checkIn($this->actor(), $eventId, $token)
            : ['message' => 'Tiket Tidak Ditemukan', 'success' => false, 'status' => 404];
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode($result['status'])->setJSON($result + ['csrf' => csrf_hash()]);
        }
        return redirect()->to(site_url(session('role') . '/scanner') . '?event=' . $eventId)->with('scan', $result);
    }

    private function screen(bool $history)
    {
        $events = $this->store->eventsFor($this->actor())->select('e.id, e.event_name, e.event_date')
            ->orderBy('e.event_date')->get()->getResultArray();
        $eventId = (int) ($this->get('event') ?: ($events[0]['id'] ?? 0));
        if ($eventId && !in_array($eventId, array_map('intval', array_column($events, 'id')), true)) {
            return $this->response->setStatusCode(403)->setBody('Akses Ditolak');
        }
        $report = new ReportService();
        $rows = $report->attendance($this->actor())->select('et.attendee_name, et.ticket_code, ci.checkin_time')
            ->where('e.id', $eventId)->where('ci.id IS NOT NULL')
            ->orderBy('ci.checkin_time', 'DESC')->get($history ? 100 : 8)->getResultArray();
        $counts = $report->attendance($this->actor())->where('e.id', $eventId)
            ->select('COUNT(ci.id) AS checked, SUM(et.status = "Valid") AS remaining')->get()->getRowArray();
        $heading = $history ? 'Riwayat Check-in' : 'Validasi Tiket';
        return view('officer/scanner', compact('events', 'eventId', 'rows', 'history', 'counts') + ['title' => $heading]);
    }
}
