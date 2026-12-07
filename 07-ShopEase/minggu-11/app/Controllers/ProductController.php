<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Katalog dan detail produk (data dari database melalui Model).
 *   GET /catalog                          -> semua produk
 *   GET /catalog/{kategori}               -> produk per kategori
 *   GET /catalog?q=...&sort=...&page=2    -> pencarian, urutan, halaman
 *   GET /product/{slug}                   -> detail satu produk
 */
class ProductController extends BaseController
{
    // Jumlah produk per halaman katalog
    private const PER_PAGE = 8;

    private CategoryModel $categoryModel;
    private ProductModel $productModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->productModel  = new ProductModel();
    }

    public function index()
    {
        return $this->showCatalog(null);
    }

    public function category(string $slug)
    {
        $kategori = $this->categoryModel->findBySlug($slug);

        // Kategori tidak dikenal -> halaman 404
        if ($kategori === null) {
            throw PageNotFoundException::forPageNotFound('Kategori "' . $slug . '" tidak ditemukan.');
        }

        return $this->showCatalog($kategori);
    }

    public function detail(string $slug)
    {
        $produk = $this->productModel->findActiveBySlug($slug);

        // Tidak ada atau nonaktif -> halaman 404
        if ($produk === null) {
            throw PageNotFoundException::forPageNotFound('Produk "' . $slug . '" tidak ditemukan.');
        }

        return view('frontend/product_detail', [
            'title'   => $produk['name'] . ' - ShopEase',
            'product' => $produk,
            'related' => $this->productModel->related($produk),
        ]);
    }

    /**
     * Tampilkan katalog (semua produk atau satu kategori),
     * dengan pencarian, urutan, dan pagination.
     */
    private function showCatalog(?array $kategori)
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $sort    = (string) $this->request->getGet('sort');

        if (! array_key_exists($sort, ProductModel::SORT_OPTIONS)) {
            $sort = 'terbaru';
        }

        $products = $this->productModel
            ->catalog($kategori === null ? null : (int) $kategori['id'], $keyword, $sort)
            ->paginate(self::PER_PAGE);

        return view('frontend/catalog', [
            'title'       => ($kategori['name'] ?? 'Katalog Produk') . ' - ShopEase',
            'categories'  => $this->categoryModel->findAll(),
            'active'      => $kategori,
            'products'    => $products,
            'pager'       => $this->productModel->pager,
            'keyword'     => $keyword,
            'sort'        => $sort,
            'sortOptions' => ProductModel::SORT_OPTIONS,
        ]);
    }
}
