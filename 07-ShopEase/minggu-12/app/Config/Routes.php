<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Daftar route ShopEase (Minggu 10: Routing, Controller, View)
 *
 * Di CodeIgniter 4 setiap URL harus didaftarkan di sini (auto routing mati).
 * Opsi 'as' memberi NAMA pada route, sehingga link di view dibuat dengan
 * url_to('nama.route') dan tidak perlu menulis alamat secara manual.
 *
 * @var RouteCollection $routes
 */

// Beranda (landing page)
$routes->get('/', 'HomeController::index', ['as' => 'home']);

// Katalog & produk
$routes->get('catalog', 'ProductController::index', ['as' => 'catalog']);
$routes->get('catalog/(:segment)', 'ProductController::category/$1', ['as' => 'catalog.category']);
$routes->get('product/(:segment)', 'ProductController::detail/$1', ['as' => 'product.detail']);

// Halaman informasi
$routes->get('about', 'PageController::about', ['as' => 'about']);
$routes->get('contact', 'PageController::contact', ['as' => 'contact']);
$routes->post('contact', 'PageController::sendContact', ['as' => 'contact.send']);

// ------------------------------------------------------------------
// Minggu 12: login admin & CRUD
// ------------------------------------------------------------------

// Login & logout
$routes->get('login', 'AuthController::login', ['as' => 'login']);
$routes->post('login', 'AuthController::attempt', ['as' => 'login.attempt']);
$routes->post('logout', 'AuthController::logout', ['as' => 'logout']);

// Halaman admin: semua route di grup ini dijaga filter 'auth'
$routes->group('admin', ['filter' => 'auth', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'DashboardController::index', ['as' => 'admin.dashboard']);

    // CRUD kategori
    $routes->get('categories', 'CategoryController::index', ['as' => 'admin.categories']);
    $routes->get('categories/create', 'CategoryController::create', ['as' => 'admin.categories.create']);
    $routes->post('categories', 'CategoryController::store', ['as' => 'admin.categories.store']);
    $routes->get('categories/(:num)/edit', 'CategoryController::edit/$1', ['as' => 'admin.categories.edit']);
    $routes->post('categories/(:num)/update', 'CategoryController::update/$1', ['as' => 'admin.categories.update']);
    $routes->post('categories/(:num)/delete', 'CategoryController::delete/$1', ['as' => 'admin.categories.delete']);

    // CRUD produk
    $routes->get('products', 'ProductController::index', ['as' => 'admin.products']);
    $routes->get('products/create', 'ProductController::create', ['as' => 'admin.products.create']);
    $routes->post('products', 'ProductController::store', ['as' => 'admin.products.store']);
    $routes->get('products/(:num)/edit', 'ProductController::edit/$1', ['as' => 'admin.products.edit']);
    $routes->post('products/(:num)/update', 'ProductController::update/$1', ['as' => 'admin.products.update']);
    $routes->post('products/(:num)/delete', 'ProductController::delete/$1', ['as' => 'admin.products.delete']);
});
