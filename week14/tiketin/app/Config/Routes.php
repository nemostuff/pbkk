<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->get('/', 'EventController::home');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');
$routes->get('login', 'AuthController::login');
$routes->get('register', 'AuthController::register');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');
$routes->get('ketentuan-demo', 'EventController::terms');
$routes->post('webhooks/payment', 'PaymentController::webhook');

$routes->group('customer', ['filter' => 'role:customer'], static function ($routes) {
    $routes->get('dashboard', 'BookingController::dashboard');
    $routes->get('profile', 'AuthController::profile');
    $routes->post('profile', 'AuthController::updateProfile');
    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::storeBooking');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->get('bookings/(:segment)/receipt', 'BookingController::receipt/$1');
    $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1');
    $routes->get('checkout/(:segment)', 'BookingController::checkout/$1');
    $routes->post('checkout/(:segment)', 'BookingController::review/$1');
    $routes->post('payments', 'PaymentController::create');
    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::pdf/$1');
});

foreach (['admin', 'organizer'] as $role) {
    $routes->group($role, ['filter' => 'role:' . $role], static function ($routes) use ($role) {
        $routes->get('dashboard', 'ReportController::dashboard');
        foreach (['events' => 'events', 'ticket-categories' => 'tickets'] as $path => $resource) {
            $routes->get($path, "ManagementController::index/$resource");
            $routes->get("$path/new", "ManagementController::form/$resource");
            $routes->get("$path/(:num)", "ManagementController::form/$resource/$1");
            $routes->post($path, "ManagementController::save/$resource");
            $routes->put("$path/(:num)", "ManagementController::save/$resource/$1");
            $routes->delete("$path/(:num)", "ManagementController::archive/$resource/$1");
        }
        $routes->get('bookings', 'ReportController::bookings');
        $routes->post('bookings/(:num)/cancel', 'BookingController::staffCancel/$1');
        $routes->get('payments', 'ReportController::payments');
        $routes->post('payments/(:num)/simulate', 'PaymentController::simulate/$1');
        $routes->get('participants', 'ReportController::participants');
        $routes->get('reports', 'ReportController::index');
        $routes->get('reports/(:segment)', 'ReportController::export/$1');
        $routes->get('scanner', 'ValidationController::scanner');
        $routes->post('validate', 'ValidationController::validateTicket');
        $routes->get('check-ins', 'ValidationController::history');
        if ($role === 'admin') {
            foreach (['users' => 'users', 'event-categories' => 'categories'] as $path => $resource) {
                $routes->get($path, "ManagementController::index/$resource");
                $routes->get("$path/new", "ManagementController::form/$resource");
                $routes->get("$path/(:num)", "ManagementController::form/$resource/$1");
                $routes->post($path, "ManagementController::save/$resource");
                $routes->put("$path/(:num)", "ManagementController::save/$resource/$1");
                $routes->delete("$path/(:num)", "ManagementController::archive/$resource/$1");
            }
            $routes->post('events/(:num)/officers', 'ManagementController::assign/$1');
            $routes->get('settings', 'ManagementController::settings');
            $routes->post('settings', 'ManagementController::updateSettings');
        }
    });
}

$routes->group('officer', ['filter' => 'role:officer'], static function ($routes) {
    $routes->get('dashboard', 'ValidationController::scanner');
    $routes->get('events', 'ValidationController::scanner');
    $routes->get('scanner', 'ValidationController::scanner');
    $routes->post('validate', 'ValidationController::validateTicket');
    $routes->get('check-ins', 'ValidationController::history');
});
