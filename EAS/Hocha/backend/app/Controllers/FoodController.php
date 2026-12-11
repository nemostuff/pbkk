<?php

namespace App\Controllers;

abstract class FoodController extends BaseController
{
    protected function page(string $body, string $title, array $data = []): string
    {
        helper('hocha');
        return view('food/layout', $data + [
            'body' => $body,
            'title' => $title,
            'account' => session('account'),
            'cartCount' => array_sum(\App\Libraries\CartItems::quantities()),
        ]);
    }

    protected function backWith(string $path, string $message, string $type = 'error')
    {
        return redirect()->to(site_url($path))->with($type, $message);
    }

    protected function check(array $rules): bool
    {
        return $this->validateData($this->request->getPost(), $rules);
    }

    protected function paginateQuery(\CodeIgniter\Database\BaseBuilder $query, int $perPage = 15): array
    {
        $pager = service('pager');
        $total = (clone $query)->countAllResults();
        $page = min($pager->getCurrentPage(), max(1, (int) ceil($total / $perPage)));
        $pager->store('default', $page, $perPage, $total);
        return $query->get($perPage, ($page - 1) * $perPage)->getResultArray();
    }

    protected function invalid(string $path)
    {
        return redirect()->to(site_url($path))->withInput()->with('error', implode(' ', $this->validator->getErrors()));
    }
}
