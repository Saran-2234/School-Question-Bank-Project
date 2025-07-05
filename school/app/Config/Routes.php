<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//<<<<<<< HEAD
// $routes->get('/', 'Home::index');


$routes->get('/', 'Landing::index'); // for landing page
$routes->get('/register', 'Landing::register'); // for register page

//=======
// $routes->get('/', 'Home::index');
//>>>>>>> 6336b7430e471ed0ae7cecd7d2a60e17fbd22be9
$routes->get('superadmin/login', 'SuperadminLoginController::showLoginForm');
$routes->post('superadmin/login', 'SuperadminLoginController::login');
$routes->get('superadmin/logout', 'SuperadminLoginController::logout');
