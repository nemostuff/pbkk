<?php

namespace App\Controllers;

use App\Models\EventCatalog;
use App\Services\BookingService;
use App\Services\PaymentSimulator;
use App\Services\TicketService;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;
use Dompdf\Dompdf;

class BookingController extends PortalController
{
    public function dashboard()
    {
        return $this->listing(true);
    }

    public function index()
    {
        return $this->listing(false);
    }

    public function checkout(string $slug)
    {
        $event = $this->publicEvent($slug);
        (new BookingService())->expireDue((int) $event['id']);
        return view('customer/checkout', [
            'title' => 'Pilih Tiket', 'event' => $event, 'tickets' => (new EventCatalog())->tickets((int) $event['id']),
        ]);
    }

    public function review(string $slug)
    {
        $event = $this->publicEvent($slug);
        $booking = new BookingService();
        $booking->expireDue((int) $event['id']);
        $quantities = (array) $this->request->getPost('quantity');
        $attendees = (array) $this->request->getPost('attendees');
        try {
            $quote = $booking->quote((int) $event['id'], $quantities, $attendees);
        } catch (DomainException $exception) {
            return $this->go('customer/checkout/' . $slug, $exception->getMessage(), 'error');
        }
        $nonce = bin2hex(random_bytes(16));
        session()->set('checkout', ['userId' => session('user_id'), 'nonce' => $nonce, 'event' => $event['id'],
            'slug' => $slug, 'quantities' => $quantities, 'attendees' => $attendees, 'quote' => $quote]);
        return view('customer/review', compact('event', 'quote', 'nonce') + ['title' => 'Tinjau Pesanan']);
    }

    public function storeBooking()
    {
        $draft = session('checkout');
        if (!$draft || $draft['userId'] !== session('user_id') || !hash_equals($draft['nonce'], $this->post('checkout_token'))) {
            return $this->go('events', 'Tinjau pesanan sebelum melanjutkan.', 'error');
        }
        try {
            $code = (new BookingService())->reserve($draft['userId'], (int) $draft['event'], $draft['quantities'], $draft['attendees'], $draft['quote']);
        } catch (DomainException $exception) {
            return $this->go('customer/checkout/' . $draft['slug'], $exception->getMessage(), 'error');
        }
        session()->remove('checkout');
        return $this->go('customer/bookings/' . $code, 'Pesanan dibuat. Selesaikan pembayaran sebelum tenggat.');
    }

    public function show(string $code)
    {
        $userId = (int) session('user_id');
        $service = new BookingService();
        $service->expireDue(userId: $userId);
        $booking = $this->ownedBooking($code);
        $items = $service->items((int) $booking['id']);
        $payments = $this->store->table('payments')->where('booking_id', $booking['id'])->orderBy('id', 'DESC')->get()->getResultArray();
        $tickets = (new TicketService())->owned($userId)->where('b.id', $booking['id'])->get()->getResultArray();
        $simulation = (new PaymentSimulator())->enabled();
        return view('customer/booking', compact('booking', 'items', 'payments', 'tickets', 'simulation') + ['title' => 'Detail Pesanan']);
    }

    public function cancel(string $code)
    {
        $booking = $this->ownedBooking($code);
        return $this->cancelBooking((int) $booking['id'], 'customer/bookings/' . $code);
    }

    public function receipt(string $code)
    {
        $booking = $this->ownedBooking($code);
        $payment = $this->store->table('payments')->where('settled_booking_id', $booking['id'])
            ->whereIn('payment_status', ['Paid', 'Refunded'])->get()->getRowArray()
            ?? throw PageNotFoundException::forPageNotFound();
        $pdf = new Dompdf();
        $pdf->loadHtml(view('pdf/receipt', compact('booking', 'payment')), 'UTF-8');
        $pdf->setPaper('a5');
        $pdf->render();
        return $this->response->download($booking['booking_code'] . '-bukti.pdf', $pdf->output(), true);
    }

    public function staffCancel(int $id)
    {
        $booking = $this->store->find('bookings', $id) ?? throw PageNotFoundException::forPageNotFound();
        $this->event((int) $booking['event_id']);
        return $this->cancelBooking($id, session('role') . '/bookings');
    }

    private function cancelBooking(int $id, string $path)
    {
        try {
            (new BookingService())->cancel($id, $this->actor());
        } catch (DomainException $exception) {
            return $this->go($path, $exception->getMessage(), 'error');
        }
        return $this->go($path, 'Status pesanan diperbarui.');
    }

    private function listing(bool $dashboard)
    {
        $id = (int) session('user_id');
        (new BookingService())->expireDue(userId: $id);
        $bookings = $this->bookingQuery()->where('b.user_id', $id)->orderBy('b.id', 'DESC')->get()->getResultArray();
        return view('customer/bookings', compact('bookings', 'dashboard') + ['title' => $dashboard ? 'Ruang Tiket Saya' : 'Riwayat Pesanan']);
    }

    private function publicEvent(string $slug): array
    {
        return (new EventCatalog())->publicEvents()->where('e.slug', $slug)->get()->getRowArray()
            ?? throw PageNotFoundException::forPageNotFound();
    }

    private function ownedBooking(string $code): array
    {
        return $this->bookingQuery()->where(['b.booking_code' => $code, 'b.user_id' => session('user_id')])->get()->getRowArray()
            ?? throw PageNotFoundException::forPageNotFound();
    }

    private function bookingQuery()
    {
        return $this->store->table('bookings b')->join('events e', 'e.id=b.event_id')
            ->select('b.*, e.event_name, e.slug, e.event_date, e.venue, e.poster');
    }
}
