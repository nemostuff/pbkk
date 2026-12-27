<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->has('user_id')) {
            if ($request->getMethod() === 'GET') {
                session()->set('return_path', uri_string());
            }
            return redirect()->to(site_url('login'));
        }
        if (!in_array(session('role'), $arguments ?? [], true)) {
            return service('response')->setStatusCode(403)->setBody('Akses Ditolak');
        }
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'private, no-store');
    }
}
