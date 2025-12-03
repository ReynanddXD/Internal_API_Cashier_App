<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

/**
 * -----------------------------
 * AUTH (Register, Login, Logout)
 * -----------------------------
 */

// Registrasi
// POST http://.../public/registrasi
$routes->post('registrasi', 'RegistrasiController::create');

// Login
// POST http://.../public/login
$routes->post('login', 'LoginController::login');

// Logout
// POST http://.../public/logout
$routes->post('logout', 'LogoutController::logout');

/**
 * -----------------------------
 * PRODUK (CRUD)
 * -----------------------------
 */
$routes->group('produk', function($routes) {

    // GET /produk -> ProductController::index()
    $routes->get('/', 'ProductController::index');

    // GET /produk/(:num) -> ProductController::show($1)
    $routes->get('(:num)', 'ProductController::show/$1');

    // POST /produk -> ProductController::create()
    $routes->post('/', 'ProductController::create');

    // PUT /produk/(:num) -> ProductController::update($1)
    $routes->put('(:num)', 'ProductController::update/$1');

    // DELETE /produk/(:num) -> ProductController::delete($1)
    $routes->delete('(:num)', 'ProductController::delete/$1');
});

/**
 * -----------------------------------------
 * ROUTE: TRANSAKSI & CHECKOUT
 * -----------------------------------------
 */
$routes->group('transaksi', function($routes) {

    // GET /transaksi -> semua transaksi
    $routes->get('/', 'TransactionController::index');

    // GET /transaksi/(:num) -> detail transaksi + items
    $routes->get('(:num)', 'TransactionController::show/$1');

    // POST /transaksi -> membuat transaksi + checkout
    $routes->post('/', 'TransactionController::create');
});

$routes->get('produk/lastkode', 'ProductController::lastKode');

$routes->get('dashboard/summary', 'DashboardController::summary');


