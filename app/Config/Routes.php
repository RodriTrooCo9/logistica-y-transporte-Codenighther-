<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

$routes->get('dashboard', 'Dashboard::index');

$routes->resource('mascotas');
$routes->resource('enfermedades');
$routes->resource('duenos');
//$routes->resource('vehicles');
//$routes->resource('trips');
$routes->resource('users');
