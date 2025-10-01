<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default
$routes->get('/', 'Login::index');

// Login
$routes->get('/login', 'Login::index');
$routes->post('/login/process', 'Login::process');
$routes->get('/logout', 'Login::logout');

// Admin area
$routes->group('admin', ['filter' => 'adminfilter'], function($routes) {
    $routes->get('dashboard', 'Admin::dashboard');
});

// User area
$routes->group('user', ['filter' => 'userfilter'], function($routes) {
    $routes->get('dashboard', 'User::dashboard');
});

