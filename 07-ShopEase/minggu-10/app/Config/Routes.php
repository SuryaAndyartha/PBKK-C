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
