<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'HomeController::index');
$routes->get('about', 'HomeController::about');
$routes->get('contact', 'HomeController::contact');
$routes->post('contact', 'HomeController::checkContact', ['filter' => 'csrf']);

$routes->get('products', 'ProductController::index');
$routes->get('products/(:num)', 'ProductController::detail/$1');
$routes->get('categories/(:segment)', 'ProductController::category/$1');

$routes->set404Override('\App\Controllers\HomeController::notFound');
