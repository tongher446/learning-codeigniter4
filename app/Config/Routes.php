<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
// Define custom API endpoints
$routes->get('customer', 'Customer::index');
$routes->post('customer', 'Customer::create');

// Auto-generate full CRUD routes for an API resource
$routes->resource('products', ['controller' => 'ProductController']);