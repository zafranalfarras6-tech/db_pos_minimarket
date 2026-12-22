<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengaturanTokoTable extends Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `pengaturan_toko` (
                `id`               INT(11) NOT NULL DEFAULT 1 PRIMARY KEY,
                `nama_toko`        VARCHAR(150) NOT NULL,
                `tagline`          VARCHAR(200) DEFAULT NULL,
                `alamat`           TEXT NOT NULL,
                `telepon`          VARCHAR(50) NOT NULL,
                `email`            VARCHAR(100) DEFAULT NULL,
                `pemilik_pimpinan` VARCHAR(100) DEFAULT NULL,
                `footer_struk`     TEXT DEFAULT NULL,
                `updated_at`       DATETIME DEFAULT CURRENT_TIMESTAMP() ON UPDATE CURRENT_TIMESTAMP()
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");

        // Isi 1 baris data awal (id = 1) jika tabel masih kosong
        $exists = $this->db->table('pengaturan_toko')->where('id', 1)->countAllResults();
        if ($exists === 0) {
            $this->db->table('pengaturan_toko')->insert([
                'id'               => 1,
                'nama_toko'        => 'SMART POS MINIMARKET',
                'tagline'          => 'Minimarket Kampus',
                'alamat'           => 'Jl. Damar No. 69, Padang',
                'telepon'          => '(0751) 123456',
                'email'            => 'pos@jayanusa.ac.id',
                'pemilik_pimpinan' => 'Isnardi, M.Kom',
                'footer_struk'     => 'TERIMA KASIH ATAS KUNJUNGAN ANDA.',
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('pengaturan_toko', true);
    }
}
