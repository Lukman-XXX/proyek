<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setAutoRoute(false);

$routes->get('/', 'Home::index');

// Auth Routes
$routes->get('login', 'Auth::login');
$routes->post('login/attempt', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register/attempt', 'Auth::attemptRegister');
$routes->get('logout', 'Auth::logout');

$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('forgot-password', 'Auth::sendResetLink');

$routes->get('reset-password', 'Auth::resetPassword');
$routes->post('reset-password', 'Auth::processResetPassword');


// Admin Routes
$routes->get('admin/dashboard', 'Admin\Dashboard::index');
$routes->get('admin/orders', 'Admin\Orders::index');
$routes->post('admin/orders/update/(:num)', 'Admin\Orders::update/$1');
$routes->get('admin/orders/delete/(:num)', 'Admin\Orders::delete/$1');
$routes->get('admin/raw-materials', 'Admin\RawMaterials::index');
$routes->post('admin/raw-materials/store', 'Admin\RawMaterials::store');
$routes->post('admin/raw-materials/update/(:num)', 'Admin\RawMaterials::update/$1');
$routes->get('admin/raw-materials/delete/(:num)', 'Admin\RawMaterials::delete/$1');
$routes->get('admin/products', 'Admin\Products::index');
$routes->post('admin/products/store', 'Admin\Products::store');
$routes->post('admin/products/update/(:num)', 'Admin\Products::update/$1');
$routes->get('admin/products/delete/(:num)', 'Admin\Products::delete/$1');

// Pelanggan Routes
$routes->get('pelanggan/orders', 'Pelanggan\Orders::index');
$routes->get('pelanggan/dashboard', 'Pelanggan\Dashboard::index');
$routes->post('pelanggan/orders/store', 'Pelanggan\Orders::store');
$routes->get('pelanggan/orders/create/(:num)', 'Pelanggan\Orders::create/$1');
$routes->get('pelanggan/orders/detail/(:num)', 'Pelanggan\Orders::detail/$1');
$routes->get('pelanggan/orders/success', 'Pelanggan\Orders::success');



// Test
$routes->get('testdb', 'TestDb::index');