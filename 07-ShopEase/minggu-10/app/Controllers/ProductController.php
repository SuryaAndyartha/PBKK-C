<?php

namespace App\Controllers;

use App\Libraries\Katalog;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Katalog dan detail produk.
 *   GET /catalog              -> semua produk
 *   GET /catalog/{kategori}   -> produk per kategori
 *   GET /product/{slug}       -> detail satu produk
 */
class ProductController extends BaseController
{
    private Katalog $katalog;

    public function __construct()
    {
        $this->katalog = new Katalog();
    }

    public function index()
    {
        return view('frontend/catalog', [
            'title'      => 'Katalog Produk - ShopEase',
            'categories' => $this->katalog->categories(),
            'active'     => null,                       // tidak ada filter kategori
            'products'   => $this->katalog->products(),
        ]);
    }

    public function category(string $slug)
    {
        $kategori = $this->katalog->findCategory($slug);

        // Kategori tidak dikenal -> halaman 404
        if ($kategori === null) {
            throw PageNotFoundException::forPageNotFound('Kategori "' . $slug . '" tidak ditemukan.');
        }

        return view('frontend/catalog', [
            'title'      => $kategori['name'] . ' - ShopEase',
            'categories' => $this->katalog->categories(),
            'active'     => $kategori,
            'products'   => $this->katalog->products($slug),
        ]);
    }

    public function detail(string $slug)
    {
        $produk = $this->katalog->findProduct($slug);

        if ($produk === null) {
            throw PageNotFoundException::forPageNotFound('Produk "' . $slug . '" tidak ditemukan.');
        }

        return view('frontend/product_detail', [
            'title'   => $produk['name'] . ' - ShopEase',
            'product' => $produk,
            'related' => $this->katalog->related($produk),
        ]);
    }
}
