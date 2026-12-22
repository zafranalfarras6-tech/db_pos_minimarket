<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_user'; // Sesuaikan dengan nama kolom PK di tabel users ('id_user' atau 'id_users')
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_lengkap', 'username', 'password', 'role'];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $beforeUpdate   = ['hashPassword'];

    public function getUserByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }

    protected function hashPassword(array $data): array
    {
        if (!isset($data['data']['password']) || $data['data']['password'] === '') {
            unset($data['data']['password']);
            return $data;
        }

        // Cegah hashing ulang jika password sudah berbentuk hash
        $info = password_get_info($data['data']['password']);
        if (($info['algo'] ?? 0) === 0) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }

        return $data;
    }
}