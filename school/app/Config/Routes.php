<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Landing::index');
$routes->get('/register', 'Landing::register'); 
$routes->get('/login', 'Landing::login'); 
$routes->get('register', 'SchoolController::showRegisterForm');
$routes->post('school/register', 'SchoolController::register');

//for email otp verification
$routes->post('/register/send-otp', 'Register::sendOtp');
$routes->post('/register/verify-otp', 'Register::verifyOtp');

// for superadmin login
$routes->post('/auth/login', 'Auth::login');
$routes->get('superadmin/dashboard', 'SuperAdmin::dashboard'); // superadmin panel

// $routes->post('schooladmin/login', 'SchoolAdminController::login');
// your combined login page
$routes->post('auth/login', 'Auth::login');


// logout
$routes->get('logout', 'Auth::logout');
//  $routes->get('logout', 'Landing::logout');

// Update these routes to match what the JavaScript is calling
$routes->group('superadmin', ['filter' => 'auth'], function($routes) {
    $routes->post('approve/(:num)', 'SuperAdmin::approveSchool/$1');
    $routes->post('reject/(:num)', 'SuperAdmin::rejectSchool/$1');
});
$routes->get('superadmin/school/(:num)/details', 'SuperAdmin::viewSchoolDetails/$1');

// Keep the admin group routes as well for other functionality
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->group('schools', function($routes) {
        $routes->get('pending', 'SchoolController::pending');
        $routes->post('approve/(:num)', 'SchoolController::approve/$1');
        $routes->post('superadmin/reject/(:num)', 'SuperAdmin::rejectSchool/$1');

        //$routes->get('superadmin/school/(:num)/details', 'SuperAdmin::viewSchoolDetails/$1');
        

        // ✅ ADD THIS BELOW:
        $routes->get('active', 'SchoolController::active');

        // (Optional)
        $routes->get('all', 'SchoolController::all'); // if you want all
        });
});


// In Routes.php
$routes->post('school/check-email', 'SchoolController::checkEmail');


