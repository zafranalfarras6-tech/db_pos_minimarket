<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangMasukModel extends Model
{
    protected $table            = 'barang_masuk';
    protected $primaryKey       = 'id_masuk';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'no_faktur',
        'tgl_masuk',
        'id_supplier',
        'id_produk',
        'jumlah',
        'harga_beli',
        'total_biaya',
        'tgl_expired',
        'id_user',
        'keterangan',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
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

    public function generateNoFaktur(): string
    {
        $today = date('Ymd');
        $prefix = "BM-{$today}-";
        $last = $this->like('no_faktur', $prefix, 'after')
            ->orderBy('no_faktur', 'DESC')
            ->first();

        $newNumber = $last ? ((int) substr($last['no_faktur'], -4) + 1) : 1;
        return $prefix . str_pad((string) $newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getBarangMasukPaginated(
        int $perPage = 10,
        ?string $keyword = null,
        ?string $tglAwal = null,
        ?string $tglAkhir = null
    ): array
    {
        $builder = $this->select(
            'barang_masuk.*,
             barang_masuk.tgl_masuk AS tanggal_masuk,
             produk.nama_produk,
             produk.barcode,
             produk.satuan,
             supplier.nama_supplier,
             users.nama_lengkap AS nama_petugas'
        )
            ->join('produk', 'produk.id_produk = barang_masuk.id_produk', 'left')
            ->join('supplier', 'supplier.id_supplier = barang_masuk.id_supplier', 'left')
            ->join('users', 'users.id_user = barang_masuk.id_user', 'left')
            ->orderBy('barang_masuk.tgl_masuk', 'DESC')
            ->orderBy('barang_masuk.id_masuk', 'DESC');

        if (! empty($keyword)) {
            $builder->groupStart()
                ->like('barang_masuk.no_faktur', $keyword)
                ->orLike('produk.nama_produk', $keyword)
                ->orLike('produk.barcode', $keyword)
                ->orLike('supplier.nama_supplier', $keyword)
                ->groupEnd();
        }
        if (! empty($tglAwal)) {
            $builder->where('barang_masuk.tgl_masuk >=', $tglAwal);
        }
        if (! empty($tglAkhir)) {
            $builder->where('barang_masuk.tgl_masuk <=', $tglAkhir . ' 23:59:59');
        }

        return $builder->paginate($perPage, 'barang_masuk');
    }

    public function getDetailById(int $idMasuk): ?array
    {
        return $this->select(
            'barang_masuk.*,
             barang_masuk.tgl_masuk AS tanggal_masuk,
             produk.nama_produk,
             produk.barcode,
             produk.satuan,
             produk.stok AS stok_sekarang,
             supplier.nama_supplier,
             supplier.no_telp AS no_telp_supplier,
             supplier.nama_kontak AS kontak_supplier,
             users.nama_lengkap AS nama_petugas'
        )
            ->join('produk', 'produk.id_produk = barang_masuk.id_produk', 'left')
            ->join('supplier', 'supplier.id_supplier = barang_masuk.id_supplier', 'left')
            ->join('users', 'users.id_user = barang_masuk.id_user', 'left')
            ->where('barang_masuk.id_masuk', $idMasuk)
            ->first();
    }
}
