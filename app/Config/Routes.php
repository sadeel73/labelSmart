<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->group('',['filter'=>'routefilter:guest'],static function($routes){
$routes->get('login', 'AuthController::login',['as'=>'login']);
$routes->post('login', 'AuthController::loginHandler',['as'=>'login.handler']);
$routes->get('medication', 'Medication::form'); 
$routes->get('forgot-password', 'PasswordRestController::index', ['as' => 'password.form']);
$routes->post('forgot-password', 'PasswordRestController::reset', ['as' => 'password.reset']);


});


$routes->group('',['filter'=>'routefilter:auth'],static function($routes){
$routes->get('home', 'Admin::home',['as'=>'admin.home']);
$routes->get('medication', 'Medication::form'); 
$routes->get('form', 'Medication::form', ['as' => 'medication.form']);
$routes->post('form', 'Medication::save', ['as' => 'medication.form.post']);
$routes->get('logout', 'Admin::logout',['as'=>'admin.logout']);
$routes->get('medication_form', 'Admin::adminform');
$routes->get('homepage', 'Admin::home');
//new routes
$routes->get('medication_list', 'Medication::index', ['as' => 'medication.list']);
$routes->get('medication/edit/(:num)', 'Medication::edit/$1', ['as' => 'medication.edit']);
$routes->post('medication/update/(:num)', 'Medication::update/$1', ['as' => 'medication.update']);
$routes->get('medication_list', 'Medication::index');
$routes->get('medication-list', 'Medication::index');
$routes->post('medication_form', 'Medication::save', ['as' => 'medication.store']);
$routes->group('', ['filter' => 'routefilter:auth'], static function($routes) {
    $routes->get('print-label', 'Medication::selectForPrint', ['as' => 'medication.select.print']);
    $routes->post('print-label/view', 'Medication::viewLabel', ['as' => 'medication.view.label']);
});
$routes->get('medication_print_select', 'Medication::selectForPrint');

//medication_print_select
});
//$routes->view('login', 'pages/login');
