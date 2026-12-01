<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'CarroControler::index');

$routes->get('/vitrine', 'CarroControler::index');
