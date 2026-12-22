<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table            = 'produk';
    protected $primaryKey       = 'id_produk';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['barcode','nama_produk','id_kategori','harga_beli',
                    'harga_jual','stok','satuan','tgl_expired'];



                    public function getProdukWithkategori()
                    {
                        return $this->select('produk.*, kategori.nama_kategori')
                        ->join('kategori', 'kategori.id_kategori = produk.id_kategori')
                        ->orderBy('produk.id_produk', 'DESC')->findAll();
                    }

                  public function getProdukPaginated(int $perPage = 10, ?string $keyword = null)
{
    $builder = $this->select('produk.*, kategori.nama_kategori')
                    ->join('kategori', 'kategori.id_kategori = 
                    produk.id_kategori', 'left');

    // Filter pencarian jika keyword diisi pengguna
    if (!empty($keyword)) {
        $builder->groupStart()
                ->like('produk.nama_produk', $keyword)
                ->orLike('produk.barcode', $keyword)
                ->orLike('kategori.nama_kategori', $keyword)
                ->groupEnd();
    }

    return $builder->orderBy('produk.id_produk', 'DESC')
                   ->paginate($perPage, 'produk');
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
