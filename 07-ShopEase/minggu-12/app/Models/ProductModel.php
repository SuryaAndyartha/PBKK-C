<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model untuk tabel products.
 *
 * Method CRUD dasar (find, findAll, insert, update, delete, paginate)
 * diwarisi dari CodeIgniter\Model. Method di bawah ini adalah query
 * khusus ShopEase yang dipakai controller.
 */
class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';

    protected $allowedFields = [
        'category_id', 'name', 'slug', 'description',
        'price', 'stock', 'sold', 'image', 'status',
    ];

    protected $useTimestamps = true;

    protected $validationRules = [
        'id'          => 'permit_empty|is_natural_no_zero',   // dipakai placeholder {id} di bawah
        'category_id' => 'required|is_natural_no_zero',
        'name'        => 'required|max_length[150]',
        'slug'        => 'required|max_length[180]|alpha_dash|is_unique[products.slug,id,{id}]',
        'price'       => 'required|decimal|greater_than_equal_to[0]',
        'stock'       => 'required|is_natural',
        'status'      => 'required|in_list[active,inactive]',
    ];

    protected $validationMessages = [
        'slug' => ['is_unique' => 'Nama produk ini sudah dipakai.'],
    ];

    // Pilihan urutan di katalog
    public const SORT_OPTIONS = [
        'terbaru'  => 'Terbaru',
        'termurah' => 'Harga termurah',
        'termahal' => 'Harga termahal',
        'terlaris' => 'Terlaris',
    ];

    /**
     * Dasar semua query toko: hanya produk AKTIF, digabung (JOIN)
     * dengan data kategorinya.
     *
     * SQL: SELECT products.*, categories.name AS category_name, ...
     *      FROM products JOIN categories ON categories.id = products.category_id
     *      WHERE products.status = 'active'
     */
    public function active(): self
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug, categories.icon AS category_icon')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active');
    }

    // Produk terbaru (berdasarkan waktu ditambahkan)
    public function latest(int $limit = 4): array
    {
        return $this->active()->orderBy('products.created_at', 'DESC')->findAll($limit);
    }

    // Produk terlaris (berdasarkan jumlah terjual)
    public function bestSellers(int $limit = 4): array
    {
        return $this->active()->orderBy('products.sold', 'DESC')->findAll($limit);
    }

    // Satu produk aktif berdasarkan slug (null jika tidak ada / nonaktif)
    public function findActiveBySlug(string $slug): ?array
    {
        return $this->active()->where('products.slug', $slug)->first();
    }

    // Produk aktif lain dari kategori yang sama
    public function related(array $product, int $limit = 4): array
    {
        return $this->active()
            ->where('products.category_id', $product['category_id'])
            ->where('products.id !=', $product['id'])
            ->orderBy('products.sold', 'DESC')
            ->findAll($limit);
    }

    /**
     * Query katalog: filter kategori, pencarian nama, dan urutan.
     * Hasilnya dipotong per halaman oleh paginate() di controller.
     */
    public function catalog(?int $categoryId = null, string $keyword = '', string $sort = 'terbaru'): self
    {
        $this->active();

        if ($categoryId !== null) {
            $this->where('products.category_id', $categoryId);
        }

        if ($keyword !== '') {
            $this->like('products.name', $keyword);   // WHERE name LIKE '%kata%'
        }

        switch ($sort) {
            case 'termurah':
                $this->orderBy('products.price', 'ASC');
                break;

            case 'termahal':
                $this->orderBy('products.price', 'DESC');
                break;

            case 'terlaris':
                $this->orderBy('products.sold', 'DESC');
                break;

            default:
                $this->orderBy('products.created_at', 'DESC');
        }

        return $this;
    }

    // Jumlah produk aktif (untuk halaman Tentang)
    public function countActive(): int
    {
        return $this->where('status', 'active')->countAllResults();
    }

    /**
     * Daftar SEMUA produk untuk admin (aktif maupun nonaktif),
     * beserta nama kategorinya, yang terbaru di atas.
     */
    public function adminList(): self
    {
        return $this->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->orderBy('products.id', 'DESC');
    }

    // Jumlah produk dalam satu kategori (cek sebelum kategori dihapus)
    public function countByCategory(int $categoryId): int
    {
        return $this->where('category_id', $categoryId)->countAllResults();
    }

    /**
     * Buat slug unik dari nama, misalnya "Smart Watch" -> "smart-watch".
     * Jika sudah dipakai produk lain, ditambah angka: "smart-watch-2".
     */
    public function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $base = url_title($name, '-', true) ?: 'produk';
        $slug = $base;
        $i    = 2;

        while (true) {
            $query = $this->where('slug', $slug);
            if ($ignoreId !== null) {
                $query->where('id !=', $ignoreId);
            }
            if ($query->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
