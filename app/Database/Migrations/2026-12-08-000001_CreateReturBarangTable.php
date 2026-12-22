<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReturBarangTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_retur' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'no_retur' => ['type' => 'VARCHAR', 'constraint' => 50],
            'tanggal_retur' => ['type' => 'DATE'],
            'jenis_retur' => [
                'type' => 'ENUM',
                'constraint' => ['retur_supplier', 'retur_pelanggan'],
            ],
            'id_produk' => ['type' => 'INT', 'constraint' => 11],
            'id_supplier' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'no_faktur_ref' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'jumlah' => ['type' => 'INT', 'constraint' => 11],
            'harga_satuan' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'total_nilai' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'alasan' => ['type' => 'TEXT'],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['selesai', 'menunggu_pengganti'],
                'default' => 'menunggu_pengganti',
            ],
            'id_user' => ['type' => 'INT', 'constraint' => 11],
        ]);
        $this->forge->addKey('id_retur', true);
        $this->forge->addUniqueKey('no_retur');
        $this->forge->addForeignKey('id_produk', 'produk', 'id_produk', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_supplier', 'supplier', 'id_supplier', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('id_user', 'users', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->createTable('retur_barang', true);
    }

    public function down()
    {
        $this->forge->dropTable('retur_barang', true);
    }
}
