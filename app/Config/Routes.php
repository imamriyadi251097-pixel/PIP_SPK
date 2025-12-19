<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ================= AUTH =================
$routes->get('/', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

$routes->get('register', 'Auth::register');
$routes->post('register/save', 'Auth::save');

// ================= DASHBOARD =================
// ❗ FIX UTAMA: index, BUKAN view
$routes->get('dashboard', 'Dashboard::index');

// ================= CRUD SISWA =================
$routes->get('students', 'Students::index');
$routes->get('students/create', 'Students::create');
$routes->post('students/store', 'Students::store');
$routes->get('students/edit/(:num)', 'Students::edit/$1');
$routes->post('students/update/(:num)', 'Students::update/$1');
$routes->get('students/delete/(:num)', 'Students::delete/$1');

// ================= CRUD KRITERIA =================
$routes->get('criteria', 'Criteria::index');
$routes->get('criteria/create', 'Criteria::create');
$routes->post('criteria/store', 'Criteria::store');
$routes->get('criteria/edit/(:num)', 'Criteria::edit/$1');
$routes->post('criteria/update/(:num)', 'Criteria::update/$1');
$routes->get('criteria/delete/(:num)', 'Criteria::delete/$1');

// ================= PENILAIAN =================
$routes->get('scores', 'Scores::index');
$routes->post('scores/save', 'Scores::save');

// ================= SAW =================
$routes->get('saw', 'Saw::index');

// ================= REPORTS =================
$routes->get('reports', 'Reports::index');
$routes->get('reports/skpip', 'Reports::skpip');
$routes->get('reports/excel-dapodik', 'Reports::excel_dapodik');


// ================= PROFILE =================
$routes->get('profile', 'Profile::index');
$routes->post('profile/update', 'Profile::update');
$routes->post('profile/photo/upload', 'Profile::uploadPhoto');
