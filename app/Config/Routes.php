<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
// PUBLIC (no auth)
$routes->group('api', function($routes) {
    $routes->post('login', 'Api\AuthController::login');
});

// PROTECTED (with auth)
$routes->group('api', ['filter' => 'apiauth'], function($routes) {
    $routes->get('students', 'Api\StudentsController::index');
});