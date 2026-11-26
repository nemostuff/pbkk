<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        return view('admin/dashboard', ['title' => 'Dashboard Admin'] + (new ProductModel())->dashboard());
    }
}
