<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Store::home');
$routes->get('menu', 'Store::catalog');
$routes->get('bantuan', 'Store::help');
$routes->get('health', 'Store::health');
$routes->get('menu/(:num)', 'Store::item/$1');
$routes->get('foto/(:segment)', 'Manage::photo/$1');
$routes->get('profil', 'Accounts::profile');
$routes->post('profil', 'Accounts::saveProfile', ['filter' => 'csrf']);
$routes->get('masuk', 'Accounts::loginForm');
$routes->post('masuk', 'Accounts::login', ['filter' => 'csrf']);
$routes->get('daftar', 'Accounts::registerForm');
$routes->post('daftar', 'Accounts::register', ['filter' => 'csrf']);
$routes->post('keluar', 'Accounts::logout', ['filter' => 'csrf']);
$routes->get('keranjang', 'Store::cart');
$routes->post('keranjang/tambah/(:num)', 'Store::add/$1', ['filter' => 'csrf']);
$routes->post('keranjang/ubah', 'Store::updateCart', ['filter' => 'csrf']);
$routes->post('checkout', 'Store::checkout', ['filter' => 'csrf']);
$routes->get('pesanan', 'Store::orders');
$routes->get('pesanan/(:num)', 'Store::detail/$1');
$routes->get('pesanan/(:num)/bayar', 'Store::payment/$1');
$routes->post('pesanan/(:num)/bayar', 'Store::pay/$1', ['filter' => 'csrf']);
$routes->post('pesanan/(:num)/batal', 'Store::cancel/$1', ['filter' => 'csrf']);
$routes->get('admin', 'Manage::dashboard');
$routes->get('admin/kategori', 'Manage::categories');
$routes->get('admin/menu', 'Manage::menus');
$routes->get('admin/pengguna/(:num)/edit', 'Manage::editUser/$1');
$routes->get('admin/(:segment)/baru', 'Manage::edit/$1');
$routes->get('admin/(:segment)/(:num)/edit', 'Manage::edit/$1/$2');
$routes->post('admin/(:segment)/simpan', 'Manage::save/$1', ['filter' => 'csrf']);
$routes->post('admin/(:segment)/hapus/(:num)', 'Manage::delete/$1/$2', ['filter' => 'csrf']);
$routes->get('admin/pesanan', 'Manage::orders');
$routes->get('admin/pengguna', 'Manage::users');
$routes->post('admin/pengguna/(:num)/simpan', 'Manage::saveUser/$1', ['filter' => 'csrf']);
$routes->post('admin/pesanan/(:num)/status', 'Manage::status/$1', ['filter' => 'csrf']);
$routes->get('admin/laporan', 'Manage::report');
$routes->get('admin/laporan/csv', 'Manage::csv');
