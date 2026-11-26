<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        return view('operator/dashboard', ['title' => 'Dashboard Operator'] + (new ProductModel())->dashboard());
    }
}
