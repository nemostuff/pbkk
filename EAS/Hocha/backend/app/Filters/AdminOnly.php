<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminOnly implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session('account')) {
            return redirect()->to(site_url('masuk'));
        }
        if (session('account')['role'] !== 'admin') {
            return redirect()->to(site_url())->with('error', 'Akses khusus admin.');
        }
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
