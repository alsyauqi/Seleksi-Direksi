<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Auth Routes
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::processLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::processRegister');
$routes->get('/logout', 'Auth::logout');

// Candidate Routes
$routes->group('candidate', static function ($routes) {
    $routes->get('/', 'Candidate::index');
});

// Admin Routes
$routes->group('admin', static function ($routes) {
    $routes->get('/', 'Admin::index');
});
