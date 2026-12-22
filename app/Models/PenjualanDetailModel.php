<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanDetailModel extends Model
{
    protected $table            = 'penjualan_detail';
    protected $primaryKey       = 'Id_detail';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'Id_penjualan',
        'Id_produk',
        'harga_satuan',
        'qty',
        'subtotal',
    ];

    public function getItemByPenjualan(int $idPenjualan): array
    {
        return $this->select('penjualan_detail.*, produk.nama_produk, produk.barcode, produk.satuan')
            ->join('produk', 'produk.id_produk = penjualan_detail.Id_produk', 'left')
            ->where('penjualan_detail.Id_penjualan', $idPenjualan)
            ->findAll();
    }

    public function getItemsByPenjualan(int $idPenjualan): array
    {
        return $this->getItemByPenjualan($idPenjualan);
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
