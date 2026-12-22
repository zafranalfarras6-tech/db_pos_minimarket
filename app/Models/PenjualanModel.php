<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'Id_penjualan';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'no_faktur',
        'tanggal',
        'total_kotor',
        'diskon',
        'total_bersih',
        'uang_bayar',
        'uang_kembali',
        'id_user',
    ];

    public function generateNoFaktur(): string
    {
        $today = date('Ymd');
        $prefix = 'INV-' . $today . '-';
        $last = $this->like('no_faktur', $prefix, 'after')
            ->orderBy($this->primaryKey, 'DESC')
            ->first();
        $next = 1;
        if ($last && preg_match('/-(\d+)$/', $last['no_faktur'], $matches) === 1) {
            $next = (int) $matches[1] + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function getByIdWithKasir(int $idPenjualan): ?array
    {
        return $this->select('penjualan.*, users.nama_lengkap AS nama_kasir')
            ->join('users', 'users.id_user = penjualan.id_user', 'left')
            ->where($this->table . '.' . $this->primaryKey, $idPenjualan)
            ->first();
    }

    public function getRiwayatPaginated(int $perPage = 15): array
    {
        return $this->select('penjualan.*, users.nama_lengkap AS nama_kasir')
            ->join('users', 'users.id_user = penjualan.id_user', 'left')
            ->orderBy('penjualan.tanggal', 'DESC')
            ->orderBy('penjualan.' . $this->primaryKey, 'DESC')
            ->paginate($perPage, 'penjualan');
    }

    public function getLaporanPenjualan(string $tglAwal, string $tglAkhir, int $idUser = 0): array
    {
        $sql = 'SELECT
                    penjualan.Id_penjualan,
                    penjualan.no_faktur,
                    penjualan.tanggal,
                    penjualan.total_kotor,
                    penjualan.diskon,
                    penjualan.total_bersih,
                    penjualan.id_user,
                    users.nama_lengkap AS nama_kasir,
                    COALESCE(SUM(penjualan_detail.qty * produk.harga_beli), 0) AS total_modal
                FROM penjualan
                LEFT JOIN users ON users.id_user = penjualan.id_user
                LEFT JOIN penjualan_detail ON penjualan_detail.Id_penjualan = penjualan.Id_penjualan
                LEFT JOIN produk ON produk.id_produk = penjualan_detail.Id_produk
                WHERE penjualan.tanggal >= ?
                  AND penjualan.tanggal < DATE_ADD(?, INTERVAL 1 DAY)';

        $params = [$tglAwal . ' 00:00:00', $tglAkhir];

        if ($idUser > 0) {
            $sql .= ' AND penjualan.id_user = ?';
            $params[] = $idUser;
        }

        $sql .= ' GROUP BY penjualan.Id_penjualan, penjualan.no_faktur, penjualan.tanggal,
                         penjualan.total_kotor, penjualan.diskon, penjualan.total_bersih,
                         penjualan.id_user, users.nama_lengkap
                  ORDER BY penjualan.tanggal DESC, penjualan.Id_penjualan DESC';

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function getRingkasanLaporan(string $tglAwal, string $tglAkhir, int $idUser = 0): array
    {
        $laporan = $this->getLaporanPenjualan($tglAwal, $tglAkhir, $idUser);

        $omzetKotor = 0.0;
        $totalDiskon = 0.0;
        $pendapatanBersih = 0.0;
        $totalModal = 0.0;

        foreach ($laporan as $row) {
            $omzetKotor += (float) $row['total_kotor'];
            $totalDiskon += (float) $row['diskon'];
            $pendapatanBersih += (float) $row['total_bersih'];
            $totalModal += (float) $row['total_modal'];
        }

        $labaKotor = $pendapatanBersih - $totalModal;
        $margin = $pendapatanBersih != 0.0 ? ($labaKotor / $pendapatanBersih) * 100 : 0.0;

        return [
            'total_transaksi' => count($laporan),
            'omzet_kotor' => $omzetKotor,
            'total_diskon' => $totalDiskon,
            'pendapatan_bersih' => $pendapatanBersih,
            'total_modal' => $totalModal,
            'laba_kotor' => $labaKotor,
            'margin' => $margin,
        ];
    }

}
