<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

/**
 * Beranda / landing page ShopEase.
 * Route: GET /
 */
class HomeController extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $data = [
            'title'       => 'ShopEase - Belanja Online Mudah dan Aman',
            // Banner promosi di bagian atas beranda
            'banners'     => [
                [
                    'label'    => 'Selamat datang di ShopEase',
                    'heading'  => 'Belanja online mudah, aman, dan cepat',
                    'text'     => 'Temukan ratusan produk pilihan dari berbagai kategori dalam satu tempat.',
                    'button'   => 'Jelajahi Katalog',
                    'link'     => url_to('catalog'),
                    'variant'  => 'banner-1',
                    'icon'     => 'bi-bag-heart',
                ],
                [
                    'label'    => 'Promo Elektronik',
                    'heading'  => 'Gadget favorit dengan harga bersahabat',
                    'text'     => 'Headphone, smart watch, hingga speaker portabel untuk menemani aktivitasmu.',
                    'button'   => 'Lihat Elektronik',
                    'link'     => url_to('catalog.category', 'elektronik'),
                    'variant'  => 'banner-2',
                    'icon'     => 'bi-headphones',
                ],
                [
                    'label'    => 'Koleksi Rumah & Dapur',
                    'heading'  => 'Rumah rapi, hati senang',
                    'text'     => 'Perlengkapan rumah yang fungsional dan enak dipandang.',
                    'button'   => 'Lihat Rumah & Dapur',
                    'link'     => url_to('catalog.category', 'rumah-dapur'),
                    'variant'  => 'banner-3',
                    'icon'     => 'bi-house-heart',
                ],
            ],
            'categories'  => $categoryModel->findAll(),
            'latest'      => $productModel->latest(4),
            'bestSellers' => $productModel->bestSellers(4),
        ];

        return view('frontend/home', $data);
    }
}
