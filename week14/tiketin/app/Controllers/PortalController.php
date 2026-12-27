<?php

namespace App\Controllers;

use App\Models\TiketinStore;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class PortalController extends BaseController
{
    protected TiketinStore $store;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->store = new TiketinStore();
    }

    protected function actor(): array
    {
        return ['id' => (int) session('user_id'), 'role_name' => session('role')];
    }

    protected function post(string $name): string
    {
        $value = $this->request->getPost($name);
        return is_string($value) ? trim($value) : '';
    }

    protected function get(string $name): string
    {
        $value = $this->request->getGet($name);
        return is_string($value) ? trim($value) : '';
    }

    protected function event(int $id): array
    {
        return $this->store->eventsFor($this->actor())->select('e.*')->where('e.id', $id)->get()->getRowArray()
            ?? throw PageNotFoundException::forPageNotFound();
    }

    protected function go(string $path, string $message = '', string $kind = 'success')
    {
        return redirect()->to(site_url($path))->with($kind, $message);
    }

    protected function back(string $message)
    {
        return redirect()->back()->with('error', $message);
    }
}
