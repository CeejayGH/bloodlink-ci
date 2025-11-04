<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Router\RouteCollection;

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

// Custom routes
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('logout', 'Auth::logout');

// Dashboard
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Profile
$routes->get('profile', 'Profile::index', ['filter' => 'auth']);
$routes->post('profile/update', 'Profile::update', ['filter' => 'auth']);

// Donations
$routes->get('donations', 'Donations::index', ['filter' => 'auth']);
$routes->post('donations/record', 'Donations::record', ['filter' => 'auth']);

// Blood Requests
$routes->get('blood_requests', 'BloodRequests::index', ['filter' => 'auth']);
$routes->get('requests', 'BloodRequests::list', ['filter' => 'auth']);
$routes->post('blood_requests/save', 'BloodRequests::save', ['filter' => 'auth']);
$routes->get('blood_requests/edit/(:num)', 'BloodRequests::edit/$1', ['filter' => 'auth']);

// Search Donors & Direct Requests
$routes->get('search_donors', 'SearchDonors::index', ['filter' => 'auth']);
$routes->get('get_donor/(:num)', 'SearchDonors::getDonor/$1', ['filter' => 'auth']);
$routes->post('send_blood_request', 'SearchDonors::send_blood_request', ['filter' => 'auth']);
$routes->post('handle_blood_request/(:num)/(approve|reject)', 'SearchDonors::handle_blood_request/$1/$2', ['filter' => 'auth']);

// Admin Routes
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('users', 'Admin\Users::index');
    $routes->get('users/(:any)/(:num)', 'Admin\Users::$1/$2');
    
    $routes->get('requests', 'Admin\Requests::index');
    $routes->get('requests/(:any)/(:num)', 'Admin\Requests::$1/$2');
    
    $routes->get('donations', 'Admin\Donations::index');
});