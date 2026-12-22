<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStockOpnameTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_opname' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'no_opname' => ['type' => 'VARCHAR', 'constraint' => 50],
            'tanggal_opname' => ['type' => 'DATE'],
            'id_produk' => ['type' => 'INT', 'constraint' => 11],
            'stok_sistem' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'stok_fisik' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'selisih' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'harga_beli' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'nilai_selisih' => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'tgl_expired_baru' => ['type' => 'DATE', 'null' => true],
            'alasan' => ['type' => 'VARCHAR', 'constraint' => 255],
            'id_user' => ['type' => 'INT', 'constraint' => 11],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_opname', true);
        $this->forge->addUniqueKey('no_opname');
        $this->forge->addKey('id_produk');
        $this->forge->addKey('id_user');
        $this->forge->addKey('tanggal_opname');
        $this->forge->addForeignKey('id_produk', 'produk', 'id_produk', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_user', 'users', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->createTable('stock_opname', true);
    }

    public function down()
    {
        $this->forge->dropTable('stock_opname', true);
    }
}
