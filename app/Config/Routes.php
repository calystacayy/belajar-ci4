<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/tes', 'Coba::index');
$routes->get('/kenalan/(:any)', 'Coba::profil/$1');