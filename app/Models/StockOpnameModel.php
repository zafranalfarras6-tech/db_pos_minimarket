<?php

namespace App\Models;

use CodeIgniter\Model;

class StockOpnameModel extends Model
{
    protected $table = 'stock_opname';
    protected $primaryKey = 'id_opname';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'no_opname',
        'tanggal_opname',
        'id_produk',
        'stok_sistem',
        'stok_fisik',
        'selisih',
        'harga_beli',
        'nilai_selisih',
        'tgl_expired_baru',
        'alasan',
        'id_user',
    ];
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function generateNoOpname(): string
    {
        $today = date('Ymd');
        $prefix = 'SO-' . $today . '-';
        $last = $this->like('no_opname', $prefix, 'after')
            ->orderBy('id_opname', 'DESC')
            ->first();

        $next = $last ? ((int) substr($last['no_opname'], -4)) + 1 : 1;
        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function getOpnamePaginated(
        int $perPage = 10,
        ?string $keyword = null,
        ?string $statusSelisih = null,
        ?string $tglAwal = null,
        ?string $tglAkhir = null
    ) {
        $builder = $this->select(
            'stock_opname.*, produk.nama_produk, produk.barcode, produk.satuan,
             users.nama_lengkap AS nama_petugas'
        )
            ->join('produk', 'produk.id_produk = stock_opname.id_produk', 'left')
            ->join('users', 'users.id_user = stock_opname.id_user', 'left');

        if (! empty($keyword)) {
            $builder->groupStart()
                ->like('stock_opname.no_opname', $keyword)
                ->orLike('produk.nama_produk', $keyword)
                ->orLike('produk.barcode', $keyword)
                ->orLike('stock_opname.alasan', $keyword)
                ->groupEnd();
        }

        if ($statusSelisih === 'minus') {
            $builder->where('stock_opname.selisih <', 0);
        } elseif ($statusSelisih === 'plus') {
            $builder->where('stock_opname.selisih >', 0);
        } elseif ($statusSelisih === 'cocok') {
            $builder->where('stock_opname.selisih', 0);
        }

        if (! empty($tglAwal)) {
            $builder->where('stock_opname.tanggal_opname >=', $tglAwal);
        }
        if (! empty($tglAkhir)) {
            $builder->where('stock_opname.tanggal_opname <=', $tglAkhir);
        }

        return $builder->orderBy('stock_opname.id_opname', 'DESC')
            ->paginate($perPage, 'opname');
    }

    public function getDetailById(int $idOpname): ?array
    {
        return $this->select(
            'stock_opname.*, produk.nama_produk, produk.barcode, produk.satuan,
             produk.stok AS stok_sekarang, produk.tgl_expired AS tgl_expired_sekarang,
             users.nama_lengkap AS nama_petugas'
        )
            ->join('produk', 'produk.id_produk = stock_opname.id_produk', 'left')
            ->join('users', 'users.id_user = stock_opname.id_user', 'left')
            ->where('stock_opname.id_opname', $idOpname)
            ->first();
    }
}
