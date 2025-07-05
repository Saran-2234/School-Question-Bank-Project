<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// $routes->get('/', 'Home::index');

$routes->get('/', 'Landing::index');
$routes->get('/register', 'Landing::register'); 
$routes->get('/login', 'Landing::login'); 
$routes->get('/register', 'Register::form');
$routes->post('/register/send-otp', 'Register::sendOtp');
$routes->post('/register/verify-otp', 'Register::verifyOtp');


// $routes->get('/', 'Home::index');

$routes->get('superadmin/login', 'SuperadminLoginController::showLoginForm');
$routes->post('superadmin/login', 'SuperadminLoginController::login');
$routes->get('superadmin/logout', 'SuperadminLoginController::logout');

$routes->get('school/register', 'SchoolController::showRegistrationForm');
$routes->post('school/register', 'SchoolController::register');

