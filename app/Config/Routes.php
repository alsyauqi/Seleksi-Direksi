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
$routes->get('/register/success', 'Auth::registrationSuccess');
$routes->get('/forgot-password', 'Auth::forgotPassword');
$routes->post('/forgot-password', 'Auth::processForgotPassword');
$routes->get('/reset-password', 'Auth::resetPassword');
$routes->post('/reset-password', 'Auth::processResetPassword');
$routes->get('/logout', 'Auth::logout');

// Candidate Routes
$routes->group('candidate', static function ($routes) {
    $routes->get('/', 'Candidate::index');
    $routes->get('position', 'Candidate::selectPosition');
    $routes->post('position', 'Candidate::savePosition');
    $routes->get('documents', 'Candidate::documents');
    $routes->get('view-upload/(:num)', 'Candidate::viewUploadedDocument/$1');
    $routes->get('download-drh', 'Candidate::downloadDrhPdf');
    $routes->get('download-registration-form', 'Candidate::downloadRegistrationFormPdf');
    $routes->post('documents', 'Candidate::processDocuments');
    $routes->post('drh/draft', 'Candidate::saveDrhDraft');
    $routes->post('drh/photo', 'Candidate::uploadDrhPhoto');
    $routes->post('drh', 'Candidate::saveDrh');
});

// Admin Routes
$routes->group('admin', static function ($routes) {
    $routes->get('/', 'Admin::index');
    $routes->post('review', 'Admin::reviewDocument');
    $routes->get('view-upload/(:num)/(:num)', 'Admin::viewCandidateDocument/$1/$2');
    $routes->get('download-documents/(:num)', 'Admin::downloadCandidateDocuments/$1');
});
