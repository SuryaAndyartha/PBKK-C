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
        'name' => 'required|max_length[100]',
        'slug' => 'required|max_length[120]|alpha_dash|is_unique[categories.slug,id,{id}]',
    ];

    /**
     * Satu kategori berdasarkan slug, misalnya "elektronik".
     * SQL: SELECT * FROM categories WHERE slug = ? LIMIT 1
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }
}
