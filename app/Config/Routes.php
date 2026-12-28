<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'CInstalaciones::index');
$routes->post('/filtrar', 'CInstalaciones::index');

$routes->get('/login', 'CUsuarios::login');
$routes->post('/login', 'CUsuarios::login');

$routes->get('/registro', 'CUsuarios::registro');
$routes->post('/registro', 'CUsuarios::registro');

$routes->get('/logout', 'CUsuarios::logout');

$routes->get('/reservar/(:num)', 'CReservas::seleccionar_horario/$1');
$routes->post('/reservar/(:num)', 'CReservas::seleccionar_horario/$1');

$routes->get('/confirmar', 'CReservas::confirmar_reserva');
$routes->post('/confirmar', 'CReservas::confirmar_reserva');

$routes->get('/mis-reservas', 'CReservas::mis_reservas');

$routes->get('/cancelar/(:num)', 'CReservas::cancelar/$1');

$routes->get('/admin', 'CAdmin::index');
$routes->get('/ver-reservas/(:num)', 'CAdmin::ver/$1');

// Examen:
$routes->get('/reservas-futuras', 'CAdmin::reservas_futuras');
$routes->get('/reservas-futuras/ver-usuario/(:num)', 'CAdmin::cambio_usuario/$1');
$routes->post('/reservas-futuras/ver-usuario/(:num)', 'CAdmin::cambio_usuario/$1');

//---------------------------------------------------------------------

// Aviso: A partir de aquí las funcionalidades han sido desarrolladas parcialmente utilizando IA.
// Esto se debe a la complejidad de adaptar la librería deseada al proyecto y la falta de tiempo para terminarlo.
$routes->get('/admin-vacantes/(:num)', 'CAdmin::vacantes/$1');
$routes->get('/admin-vacantes/(:num)/(:num)/(:num)', 'CAdmin::vacantes/$1/$2/$3');
$routes->get('/admin-vacantes/detalle/(:num)/(:num)/(:num)/(:num)', 'CAdmin::detalle/$1/$2/$3/$4');
$routes->post('/admin-vacantes/detalle/(:num)/(:num)/(:num)/(:num)', 'CAdmin::agregarVacante/$1/$2/$3/$4');
//----------------------------------------------------------------------------------------------------------------