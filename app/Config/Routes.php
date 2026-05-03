<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('registerPage', 'Auth::registerPage'); 
$routes->post('auth/register', 'Auth::register');
$routes->post('auth/login', 'Auth::login');    
$routes->get('logout', 'Auth::logout');
$routes->get('dashboard', 'Dashboard::index'); 
$routes->get('admin/userapproval', 'Admin::userapproval');
$routes->get('admin/approveuserforlogin/(:num)', 'Admin::approveuserforlogin/$1');
$routes->get('admin/userapprovereject/(:num)', 'Admin::userapprovereject/$1');
$routes->get('expense/addexpense', 'Expense::addexpense'); 
$routes->post('expense/saveexpense', 'Expense::saveexpense');