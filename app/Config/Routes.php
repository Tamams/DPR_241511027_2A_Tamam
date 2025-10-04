<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
// Auth
$routes->get('/login', 'Login::index');
$routes->post('/login/auth', 'Login::auth');
$routes->get('/logout', 'Login::logout');

// Dashboard
$routes->get('/dashboard', 'Dashboard::index');

// CRUD Anggota
$routes->get('/anggota', 'Anggota::index');
$routes->get('/anggota/add', 'Anggota::add');
$routes->post('/anggota/save', 'Anggota::save');
$routes->get('/anggota/edit/(:num)', 'Anggota::edit/$1');
$routes->post('/anggota/update/(:num)', 'Anggota::update/$1');
$routes->get('/anggota/delete/(:num)', 'Anggota::delete/$1');

// CRUD Komponen (PAKAI KomponenGaji)
$routes->group('komponen', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'KomponenGaji::index');
    $routes->get('add', 'KomponenGaji::add');
    $routes->post('save', 'KomponenGaji::save');
    $routes->get('edit/(:num)', 'KomponenGaji::edit/$1');
    $routes->post('update/(:num)', 'KomponenGaji::update/$1');
    $routes->get('delete/(:num)', 'KomponenGaji::delete/$1');
});

// Alias langsung ke index komponen
$routes->get('komponen', 'KomponenGaji::index', ['filter' => 'auth']);


// ===================
// Penggajian (Admin)
// ===================
$routes->get('/penggajian', 'Penggajian::index');
$routes->get('/penggajian/create', 'Penggajian::create');
$routes->post('/penggajian/store', 'Penggajian::store');
$routes->get('/penggajian/delete/(:num)/(:num)', 'Penggajian::delete/$1/$2');


// ===================
// Penggajian (Public)
// ===================
$routes->get('/transparansi', 'Dashboard::public');
$routes->get('/transparansi/detail/(:num)', 'Dashboard::detail/$1');



