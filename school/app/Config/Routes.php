<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// $routes->get('/', 'Home::index');

$routes->get('/', 'Landing::index');

// $routes->get('/', 'Home::index');

$routes->get('superadmin/login', 'SuperadminLoginController::showLoginForm');
$routes->post('superadmin/login', 'SuperadminLoginController::login');
$routes->get('superadmin/logout', 'SuperadminLoginController::logout');
