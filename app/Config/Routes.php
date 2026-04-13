<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->post('/registrasi', 'RegistrasiController::registrasi');
$routes->post('/login', 'RegistrasiController::login');

$routes->group('produk', function($routes){
    $routes->post('create', 'ProdukController::create');
    $routes->get('list', 'ProdukController::list');
    $routes->get('detail/(:num)', 'ProdukController::detail/$1');
    $routes->put('update/(:num)', 'ProdukController::update/$1');
    $routes->delete('delete/(:num)', 'ProdukController::delete/$1');
});