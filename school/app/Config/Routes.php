<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Landing::index');
// 📌 Use this one only if Landing handles register:
$routes->get('/register', 'Landing::register');

// 📌 Or this, if SchoolController handles it (comment one):
// $routes->get('register', 'SchoolController::showRegisterForm');
$routes->post('school/register', 'SchoolController::register');

// 🔐 Email OTP verification
$routes->post('/register/send-otp', 'Register::sendOtp');
$routes->post('/register/verify-otp', 'Register::verifyOtp');

// ✅ Combined login logic
$routes->get('login/superadmin', 'Auth::superadminLogin');
$routes->get('login/schooladmin', 'Auth::schooladminLogin');
$routes->post('auth/login', 'Auth::login');
$routes->get('logout', 'Auth::logout');


// ✅ Dashboard routes
$routes->get('superadmin/dashboard', 'SuperAdmin::dashboard');
$routes->get('schooladmin/dashboard', 'SchoolAdmin::dashboard');

// 🔓 Logout
$routes->get('logout', 'Auth::logout');

// ✅ SuperAdmin AJAX approve/reject group
$routes->group('superadmin', ['filter' => 'auth'], function($routes) {
    $routes->post('approve/(:num)', 'SuperAdmin::approveSchool/$1');
    $routes->post('reject/(:num)', 'SuperAdmin::rejectSchool/$1');
    $routes->get('school/(:num)/details', 'SuperAdmin::viewSchoolDetails/$1');
});

// ✅ School status views
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->group('schools', function($routes) {
        $routes->get('pending', 'SchoolController::pending');
        $routes->post('approve/(:num)', 'SchoolController::approve/$1');
        $routes->post('superadmin/reject/(:num)', 'SuperAdmin::rejectSchool/$1');
        $routes->get('active', 'SchoolController::active');
        $routes->get('all', 'SchoolController::all');
    });
});
$routes->get('superadmin/dashboard', 'SuperAdmin::dashboard', ['filter' => 'auth:superadmin']);
$routes->get('schooladmin/dashboard', 'SchoolAdmin::dashboard', ['filter' => 'auth:schooladmin']);

// ✅ SchoolAdmin User Management Routes
$routes->get('schooladmin/getUsers', 'SchoolAdmin::getUsers');
$routes->post('schooladmin/addUser', 'SchoolAdmin::addUser');
$routes->post('schooladmin/deleteUser/(:num)', 'SchoolAdmin::deleteUser/$1');
$routes->get('schooladmin/getUserDetails/(:num)', 'SchoolAdmin::getUserDetails/$1');


// In Routes.php
$routes->post('school/check-email', 'SchoolController::checkEmail');


