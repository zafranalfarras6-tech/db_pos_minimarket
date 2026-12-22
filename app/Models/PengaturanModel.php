<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanModel extends Model
{
    protected $table            = 'pengaturan_toko';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id', 'nama_toko', 'tagline', 'alamat', 'telepon', 'email', 'pemilik_pimpinan', 'footer_struk',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = '';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil identitas toko (single-row id = 1).
     * Fallback default dipakai bila baris belum ada / tabel belum dimigrasi.
     */
    public function getToko(): array
    {
        try {
            $row = $this->find(1);
            if (is_array($row) && $row !== []) {
                return $row;
            }
        } catch (\Throwable $e) {
            // Tabel pengaturan_toko belum ada: gunakan data default.
        }

        return [
            'id'               => 1,
            'nama_toko'        => 'SMART POS MINIMARKET',
            'tagline'          => 'Minimarket Kampus',
            'alamat'           => 'Jl. Damar No. 69, Padang',
            'telepon'          => '(0751) 123456',
            'email'            => 'pos@jayanusa.ac.id',
            'pemilik_pimpinan' => 'Isnardi, M.Kom',
            'footer_struk'     => 'TERIMA KASIH ATAS KUNJUNGAN ANDA.',
        ];
    }
}
