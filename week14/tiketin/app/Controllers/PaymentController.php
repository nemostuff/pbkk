<?php

namespace App\Controllers;

use App\Services\PaymentService;
use App\Services\PaymentSimulator;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;

class PaymentController extends PortalController
{
    public function create()
    {
        $code = $this->post('booking_code');
        if (!preg_match('/^TKT-[A-Z0-9-]+$/D', $code)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $path = 'customer/bookings/' . $code;
        try {
            (new PaymentService())->create($code, (int) session('user_id'), $this->post('method'));
        } catch (DomainException $exception) {
            return $this->go($path, $exception->getMessage(), 'error');
        }
        return $this->go($path, 'Percobaan pembayaran simulasi dibuat. Petugas penyelenggara akan memverifikasi hasilnya.');
    }

    public function simulate(int $id)
    {
        $simulator = new PaymentSimulator();
        $status = $this->post('result');
        if (!$simulator->enabled() || !in_array($status, ['Paid', 'Failed', 'Expired', 'Refunded'], true)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $payment = $this->store->find('payments', $id) ?? throw PageNotFoundException::forPageNotFound();
        $booking = $this->store->find('bookings', (int) $payment['booking_id']);
        $this->event((int) $booking['event_id']);
        [$body, $signature] = $simulator->callback($payment, $status);
        [$http, $result] = (new PaymentService())->callback($body, $signature);
        $this->store->audit((int) session('user_id'), 'simulate_payment', $payment['payment_reference'] . ': ' . $result);
        return $this->go(session('role') . '/payments', 'Hasil simulasi: ' . $result, $http === 200 ? 'success' : 'error');
    }

    public function webhook()
    {
        [$status, $result] = (new PaymentService())->callback($this->request->getBody() ?? '', $this->request->getHeaderLine('X-Tiketin-Signature'));
        return $this->response->setStatusCode($status)->setJSON(['result' => $result]);
    }
}
