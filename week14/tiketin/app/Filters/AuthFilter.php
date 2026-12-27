<?php

namespace App\Filters;

use App\Models\TiketinStore;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->has('user_id')) {
            return null;
        }
        $user = (new TiketinStore())->userQuery()->where('u.id', session('user_id'))->get()->getRowArray();
        if (!$user || $user['status'] !== 'active' || (int) $user['auth_version'] !== session('auth_version')) {
            session()->destroy();
            return redirect()->to(site_url('login'));
        }
        session()->set(['role' => $user['role_name'], 'display_name' => $user['name']]);
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
