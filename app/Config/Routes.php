<?php

use App\Controllers\AdminController;
use App\Controllers\CustomerController;
use App\Controllers\HomeController;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/register','CustomerController::register');
$routes->post('/register','CustomerController::registerPost');

$routes->get('/login','CustomerController::login');
$routes->post('/login','CustomerController::loginPost');
$routes->get('/logout','CustomerController::logout');

$routes->get('/home', 'CustomerController::home',['filter' => 'auth']);


// Admin Routes

$routes->get('admin/dashboard', 'AdminController::admin_dashboard');

$routes->get('/admin/login','AdminController::login');
$routes->post('/admin/login','AdminController::loginPost');

$routes->get('/delete', 'AdminController::delete_customer');

$routes->get('admin/logout','AdminController::logout');

$routes->get('/admin/products','AdminController::products');
$routes->post('/admin/products','AdminController::productsPost');

$routes->get('/admin/orders','AdminController::orders');


// Home Routes

$routes->get('/cart','HomeController::cart');



//payment routes
$routes->get('/pament',"PaymentController::purchase");


//after payment thank you page
$routes->get('/thank-you', function() {
    return view('thank_you');
});
