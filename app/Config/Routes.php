<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'CInstalaciones::index');
$routes->post('/filtrar', 'CInstalaciones::index');

$routes->get('/login', 'CUsuarios::login');
$routes->post('/login', 'CUsuarios::login');

$routes->get('/registro', 'CUsuarios::registro');
$routes->post('/registro', 'CUsuarios::registro');

$routes->get('/reservar/(:num)', 'CReservas::seleccionar_horario/$1');
$routes->post('/reservar/(:num)', 'CReservas::seleccionar_horario/$1');

$routes->get('/confirmar', 'CReservas::confirmar_reserva');
$routes->post('/confirmar', 'CReservas::confirmar_reserva');

$routes->get('/mis-reservas', 'CReservas::mis_reservas');

$routes->get('/cancelar/(:num)', 'CReservas::cancelar/$1');

$routes->get('/admin', 'CAdmin::index');
$routes->get('/ver-reservas/(:num)', 'CAdmin::ver/$1');
$routes->get('/admin-vacantes/(:num)', 'CAdmin::vacantes/$1');

