<?php

namespace App\Models;

use CodeIgniter\Model;

class ReturBarangModel extends Model
{
    protected $table            = 'retur_barang';
    protected $primaryKey       = 'id_retur';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'no_retur',
        'tanggal_retur',
        'jenis_retur',
        'id_produk',
        'id_supplier',
        'no_faktur_ref',
        'jumlah',
        'harga_satuan',
        'total_nilai',
        'alasan',
        'status',
        'id_user',
    ];

    protected $useTimestamps = false;

    public function generateNoRetur(): string
    {
        $prefix = 'RT-' . date('Ymd') . '-';
        $last   = $this->like('no_retur', $prefix, 'after')
                       ->orderBy('id_retur', 'DESC')
                       ->first();

        $next = $last ? ((int) substr($last['no_retur'], -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function getReturPaginated(
        int $perPage = 10,
        ?string $keyword = null,
        ?string $jenis = null,
        ?string $tglAwal = null,
        ?string $tglAkhir = null
    ) {
        $builder = $this->select(
            'retur_barang.*, produk.nama_produk, produk.barcode, produk.satuan,
             supplier.nama_supplier, users.nama_lengkap AS nama_petugas'
        )
            ->join('produk', 'produk.id_produk = retur_barang.id_produk', 'left')
            ->join('supplier', 'supplier.id_supplier = retur_barang.id_supplier', 'left')
            ->join('users', 'users.id_user = retur_barang.id_user', 'left');

        if (! empty($keyword)) {
            $builder->groupStart()
                ->like('retur_barang.no_retur', $keyword)
                ->orLike('retur_barang.no_faktur_ref', $keyword)
                ->orLike('produk.nama_produk', $keyword)
                ->orLike('supplier.nama_supplier', $keyword)
                ->groupEnd();
        }
        if (! empty($jenis)) {
            $builder->where('retur_barang.jenis_retur', $jenis);
        }
        if (! empty($tglAwal)) {
            $builder->where('retur_barang.tanggal_retur >=', $tglAwal);
        }
        if (! empty($tglAkhir)) {
            $builder->where('retur_barang.tanggal_retur <=', $tglAkhir);
        }

        return $builder->orderBy('retur_barang.tanggal_retur', 'DESC')
            ->orderBy('retur_barang.id_retur', 'DESC')
            ->paginate($perPage, 'retur');
    }

    public function getDetailById(int $id): ?array
    {
        return $this->select(
            'retur_barang.*, produk.nama_produk, produk.barcode, produk.satuan,
             produk.stok AS stok_sekarang, supplier.nama_supplier,
             users.nama_lengkap AS nama_petugas'
        )
            ->join('produk', 'produk.id_produk = retur_barang.id_produk', 'left')
            ->join('supplier', 'supplier.id_supplier = retur_barang.id_supplier', 'left')
            ->join('users', 'users.id_user = retur_barang.id_user', 'left')
            ->where('retur_barang.id_retur', $id)
            ->first();
    }
}