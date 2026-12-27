<?php

namespace App\Controllers;

use App\Services\QRCodeService;
use App\Services\TicketService;
use CodeIgniter\Exceptions\PageNotFoundException;
use Dompdf\Dompdf;

class ETicketController extends PortalController
{
    public function index()
    {
        $tickets = (new TicketService())->owned((int) session('user_id'))->get()->getResultArray();
        return view('customer/tickets', ['tickets' => $tickets, 'qr' => new QRCodeService(), 'title' => 'Tiket Saya']);
    }

    public function pdf(string $code)
    {
        $ticket = (new TicketService())->owned((int) session('user_id'))->where('et.ticket_code', $code)->get()->getRowArray()
            ?? throw PageNotFoundException::forPageNotFound();
        $pdf = new Dompdf();
        $pdf->loadHtml(view('pdf/ticket', ['ticket' => $ticket, 'image' => (new QRCodeService())->image($ticket['qr_token'])]), 'UTF-8');
        $pdf->setPaper('A5');
        $pdf->render();
        return $this->response->download($ticket['ticket_code'] . '.pdf', $pdf->output(), true);
    }
}
