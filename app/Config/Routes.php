<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Allow OPTIONS requests on customer routes for preflight
$routes->options('customer', static function() {
    return response()->setStatusCode(200);
});
$routes->options('customer/(:any)', static function() {
    return response()->setStatusCode(200);
});

// Your existing routes
$routes->get('customer', 'CustomerController::index');
$routes->post('customer', 'CustomerController::create');
$routes->put('customer/(:num)', 'CustomerController::update/$1');
$routes->delete('customer/(:num)', 'CustomerController::delete/$1');
// Allow OPTIONS requests on employee routes for preflight
$routes->options('employee', static function() { return response()->setStatusCode(200); });
$routes->options('employee/(:any)', static function() { return response()->setStatusCode(200); });
// Your existing routes
$routes->get('employee', 'EmployeeController::index');


// Bank & Admin customer routes from your initial error logs
$routes->options('bank', static function() { return response()->setStatusCode(200); });
$routes->get('bank', 'BankController::index'); 

$routes->options('admin/customers', static function() { return response()->setStatusCode(200); });
$routes->get('admin/customers', 'AdminCustomerController::index');

$routes->resource('products', ['controller' => 'ProductController']);