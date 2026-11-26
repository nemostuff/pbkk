<?php

namespace App\Controllers;

use App\Models\DemoCatalog;
use CodeIgniter\HTTP\ResponseInterface;

class HomeController extends BaseController
{
    public function index(): string
    {
        $catalog = new DemoCatalog();
        $products = $catalog->activeProducts();
        $data = [
            'title' => 'Belanja kebutuhan harian',
            'activePage' => 'home',
            'categories' => $catalog->categories(),
            'promotion' => [
                'headline' => 'Temukan favorit barumu.',
                'description' => 'Dari headphone untuk perjalanan hingga perlengkapan untuk sudut favoritmu di rumah. Cari semuanya dalam satu katalog.',
                'featured' => $products[1],
                'demoRegularPrice' => 349000,
                'secondary' => $products[3],
            ],
            'latestProducts' => $products,
            'bestSellers' => $catalog->bestSellers($products),
        ];

        return view('frontend/home', $data);
    }

    public function about(): string
    {
        return view('frontend/about', [
            'title' => 'Tentang Kami',
            'activePage' => 'about',
            'categories' => (new DemoCatalog())->categories(),
        ]);
    }

    public function contact(): string
    {
        return $this->contactView();
    }

    public function checkContact(): ResponseInterface
    {
        $values = [];
        foreach (['name', 'email', 'subject', 'message'] as $key) {
            $value = $this->request->getPost($key);
            $values[$key] = is_string($value) ? trim($value) : '';
        }

        $valid = $this->validateData($values, [
            'name' => 'required|min_length[2]|max_length[80]',
            'email' => 'required|valid_email|max_length[120]',
            'subject' => 'required|min_length[3]|max_length[120]',
            'message' => 'required|min_length[10]|max_length[2000]',
        ], [
            'name' => ['required' => 'Masukkan nama.', 'min_length' => 'Nama minimal 2 karakter.', 'max_length' => 'Nama maksimal 80 karakter.'],
            'email' => ['required' => 'Masukkan email.', 'valid_email' => 'Masukkan alamat email yang valid.', 'max_length' => 'Email maksimal 120 karakter.'],
            'subject' => ['required' => 'Masukkan subjek.', 'min_length' => 'Subjek minimal 3 karakter.', 'max_length' => 'Subjek maksimal 120 karakter.'],
            'message' => ['required' => 'Masukkan pesan.', 'min_length' => 'Pesan minimal 10 karakter.', 'max_length' => 'Pesan maksimal 2.000 karakter.'],
        ]);

        $errors = $valid ? [] : $this->validator->getErrors();

        return $this->response
            ->setStatusCode($valid ? 200 : 422)
            ->setBody($this->contactView($values, $errors, $valid));
    }

    public function notFound(): ResponseInterface
    {
        return $this->response->setStatusCode(404)->setBody(view('frontend/not_found', [
            'title' => 'Halaman tidak ditemukan',
            'categories' => (new DemoCatalog())->categories(),
        ]));
    }

    private function contactView(array $values = [], array $errors = [], bool $checked = false): string
    {
        return view('frontend/contact', [
            'title' => 'Kontak',
            'activePage' => 'contact',
            'categories' => (new DemoCatalog())->categories(),
            'values' => $values,
            'errors' => $errors,
            'checked' => $checked,
        ]);
    }
}
