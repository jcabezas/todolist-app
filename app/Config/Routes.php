<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\TaskController;


/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/tasks', [TaskController::class, 'index']);
$routes->get('/tasks/(:num)', [TaskController::class, 'show']);
$routes->post('/tasks', [TaskController::class, 'create']);
$routes->put('/tasks/(:num)', [TaskController::class, 'update']);
$routes->put('/tasks/(:num)/toggle', [TaskController::class, 'toggle']);
$routes->delete('/tasks/(:num)', [TaskController::class, 'delete']);
