<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'TodoController::index');

$routes->post('todos',                  'TodoController::create');
$routes->post('todos/reorder',          'TodoController::reorder');
$routes->get('todos/trash',             'TodoController::trash');
$routes->post('todos/(:num)/status',    'TodoController::changeStatus/$1');
$routes->post('todos/(:num)/restore',   'TodoController::restore/$1');
$routes->post('todos/(:num)/delete',    'TodoController::delete/$1');
$routes->post('todos/(:num)/destroy',   'TodoController::destroy/$1');
$routes->put('todos/(:num)',            'TodoController::update/$1');
