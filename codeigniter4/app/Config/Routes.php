<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('staff', 'StaffController::index');
$routes->get('add-staff', 'StaffController::create');
$routes->post('staff-store', 'StaffController::store');
$routes->get('staff/edit/(:num)', 'StaffController::edit/$1');
$routes->post('staff/update/(:num)', 'StaffController::update/$1');
$routes->get('staff/delete/(:num)', 'StaffController::delete/$1');



