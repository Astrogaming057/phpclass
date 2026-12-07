<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/home/(:any)', 'Home::home/$1');




$routes->get('admin', 'Admin::index');
$routes->get('admin/', 'Admin::index');
$routes->get('/marathon', 'Admin::manage_marathon');
$routes->get('/add', 'Admin::add_marathon');
$routes->get('/runners', 'Admin::manage_runners');
$routes->get('/registration', 'Admin::registration_fourm');



$routes->match(['get', 'post'], '/login', 'Home::login');
$routes->match(['get', 'post'], '/create', 'Home::create');


$routes->post('/add_race', 'Admin::add_race');
$routes->get('/edit', 'Admin::edit_marathon');
$routes->post('/update_race', 'Admin::update_race');
$routes->get('/delete_race', 'Admin::delete_race');

$routes->get('/logout', 'Admin::logout');


//api
$routes->get('/api/get_races/(:any)', 'Api::get_races/$1');
$routes->get('/api/get_runners/(:any)/(:any)', 'Api::get_runners/$1/$2');
$routes->post('/api/add_runners/(:any)', 'Api::add_runners/$1');
$routes->put('/api/update_runners/(:any)', 'Api::update_runners/$1');
$routes->delete('/api/delete_runners/(:any)', 'Api::delete_runners/$1');