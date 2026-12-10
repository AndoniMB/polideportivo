<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'CInstalaciones::index');

$routes->get('/login', 'CUsuarios::login');
$routes->post('/login', 'CUsuarios::login');

$routes->get('/registro', 'CUsuarios::registro');
$routes->post('/registro', 'CUsuarios::registro');