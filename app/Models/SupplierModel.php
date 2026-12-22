<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table            = 'supplier';
    protected $primaryKey       = 'id_supplier';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_supplier',
        'alamat_supplier',
        'no_hp_supplier',
        'nama_kontak',
    ];

    public function getSupplierPaginated(int $perPage = 10, ?string $keyword = null): array
    {
        $builder = $this->orderBy('id_supplier', 'DESC');

        if (! empty($keyword)) {
            $builder->groupStart()
                ->like('nama_supplier', $keyword)
                ->orLike('alamat_supplier', $keyword)
                ->orLike('no_hp_supplier', $keyword)
                ->orLike('nama_kontak', $keyword)
                ->groupEnd();
        }

        return $builder->paginate($perPage, 'supplier');
    }

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
