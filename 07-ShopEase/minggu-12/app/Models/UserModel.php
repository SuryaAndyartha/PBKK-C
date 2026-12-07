<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model untuk tabel users (akun admin/operator/customer).
 */
class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'email', 'password', 'role'];
    protected $useTimestamps = true;

    /**
     * Satu user berdasarkan email.
     * SQL: SELECT * FROM users WHERE email = ? LIMIT 1
     */
    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }
}
