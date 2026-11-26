<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'HomeController::index');
$routes->get('about', 'HomeController::about');
$routes->get('contact', 'HomeController::contact');
$routes->post('contact', 'HomeController::checkContact');

$routes->get('products', 'ProductController::index');
$routes->get('products/(:num)', 'ProductController::detail/$1');
$routes->get('categories/(:segment)', 'ProductController::category/$1');

$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

$routes->group('admin', ['filter' => 'auth:admin'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Admin\DashboardController::index');
});

$routes->group('operator', ['filter' => 'auth:operator'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Operator\DashboardController::index');
});

$routes->set404Override('\App\Controllers\HomeController::notFound');
