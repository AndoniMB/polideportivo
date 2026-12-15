<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'CInstalaciones::index');
$routes->post('/filtrar', 'CInstalaciones::index');

$routes->get('/login', 'CUsuarios::login');
$routes->post('/login', 'CUsuarios::login');

$routes->get('/registro', 'CUsuarios::registro');
$routes->post('/registro', 'CUsuarios::registro');

$routes->get('/reservar/(:any)', 'CReservas::seleccionar_horario/$1');
$routes->post('/reservar/(:any)', 'CReservas::seleccionar_horario/$1');

$routes->get('/confirmar', 'CReservas::confirmar_reserva');
$routes->post('/confirmar', 'CReservas::confirmar_reserva');