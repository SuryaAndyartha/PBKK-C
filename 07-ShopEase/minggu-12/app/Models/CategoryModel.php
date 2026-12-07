<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model untuk tabel categories.
 *
 * Dengan mewarisi CodeIgniter\Model, method CRUD dasar sudah tersedia:
 *   find($id), findAll(), first(), insert($data), update($id, $data),
 *   delete($id), countAllResults(), dan lain-lain.
 */
class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';

    // Kolom yang boleh diisi lewat insert() / update()
    protected $allowedFields = ['name', 'slug', 'description', 'icon'];

    // created_at & updated_at diisi otomatis oleh CodeIgniter
    protected $useTimestamps = true;

    // Aturan validasi (dipakai otomatis saat insert/update, mulai Minggu 12)
    protected $validationRules = [
        'id'   => 'permit_empty|is_natural_no_zero',   // dipakai placeholder {id} di bawah
        'name' => 'required|max_length[100]',
        'slug' => 'required|max_length[120]|alpha_dash|is_unique[categories.slug,id,{id}]',
        'icon' => 'required|max_length[50]',
    ];

    protected $validationMessages = [
        'slug' => ['is_unique' => 'Nama kategori ini sudah dipakai.'],
    ];

    // Pilihan ikon kategori (Bootstrap Icons) untuk form admin
    public const ICON_OPTIONS = [
        'bi-tag'          => 'Label',
        'bi-headphones'   => 'Headphone',
        'bi-laptop'       => 'Laptop',
        'bi-phone'        => 'Ponsel',
        'bi-bag'          => 'Tas',
        'bi-watch'        => 'Jam',
        'bi-house-heart'  => 'Rumah',
        'bi-cup-hot'      => 'Dapur',
        'bi-book'         => 'Buku',
        'bi-controller'   => 'Gim',
        'bi-bicycle'      => 'Olahraga',
        'bi-heart-pulse'  => 'Kesehatan',
        'bi-palette'      => 'Hobi',
    ];

    /**
     * Satu kategori berdasarkan slug, misalnya "elektronik".
     * SQL: SELECT * FROM categories WHERE slug = ? LIMIT 1
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }

    /**
     * Semua kategori beserta jumlah produknya (untuk halaman admin).
     * SQL: SELECT categories.*, COUNT(products.id) AS product_count
     *      FROM categories LEFT JOIN products ... GROUP BY categories.id
     */
    public function withProductCount(): array
    {
        return $this->select('categories.*, COUNT(products.id) AS product_count')
            ->join('products', 'products.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name', 'ASC')
            ->findAll();
    }

    /**
     * Buat slug unik dari nama, misalnya "Rumah & Dapur" -> "rumah-dapur".
     * Jika sudah dipakai kategori lain, ditambah angka: "rumah-dapur-2".
     */
    public function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $base = url_title($name, '-', true) ?: 'kategori';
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
