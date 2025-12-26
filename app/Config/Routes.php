<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Booking::index');
$routes->get('login', 'Auth::loginRender');
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout');

$routes->group('api', function ($routes) {
    $routes->get('rooms', 'Api\RoomController::index');
    $routes->post('rooms/(:num)/toggle', 'Api\RoomController::toggle/$1');
    $routes->post('rooms/create', 'Api\RoomController::create');
    $routes->post('rooms/update/(:num)', 'Api\RoomController::update/$1');
    $routes->post('rooms/delete/(:num)', 'Api\RoomController::delete/$1');

    $routes->get('bookings', 'Api\BookingController::index');
    $routes->post('bookings/create', 'Api\BookingController::create');
    $routes->post('bookings/delete/(:num)', 'Api\BookingController::delete/$1');
});
