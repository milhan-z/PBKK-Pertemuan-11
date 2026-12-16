<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman publik
$routes->get('/', 'HomeController::index', ['as' => 'home']);
$routes->get('produk', 'ProductController::index', ['as' => 'produk']);
$routes->get('produk/(:segment)', 'ProductController::detail/$1', ['as' => 'produk.detail']);
$routes->get('kategori/(:segment)', 'ProductController::kategori/$1', ['as' => 'kategori']);
$routes->get('tentang', 'PageController::tentang', ['as' => 'tentang']);
$routes->get('kontak', 'PageController::kontak', ['as' => 'kontak']);
$routes->post('kontak', 'PageController::kirimKontak');

// Autentikasi
$routes->get('register', 'AuthController::register', ['as' => 'register']);
$routes->post('register', 'AuthController::prosesRegister');
$routes->get('login', 'AuthController::login', ['as' => 'login']);
$routes->post('login', 'AuthController::prosesLogin');
$routes->get('logout', 'AuthController::logout', ['as' => 'logout']);

// Halaman yang butuh login (semua role)
$routes->get('akun', 'AccountController::index', ['as' => 'akun', 'filter' => 'auth']);

// Halaman khusus admin
$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index', ['as' => 'admin.dashboard']);
});

// Halaman operator (admin juga boleh)
$routes->group('operator', ['filter' => 'auth:operator,admin'], static function ($routes) {
    $routes->get('stok', 'Operator\StockController::index', ['as' => 'operator.stok']);
});

$routes->set404Override('App\Controllers\PageController::notFound');
