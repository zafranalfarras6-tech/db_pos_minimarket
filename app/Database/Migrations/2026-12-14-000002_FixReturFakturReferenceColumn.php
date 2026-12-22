<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class FixReturFakturReferenceColumn extends Migration
{
    public function up()
    {
        $this->renameReferenceColumn('no_faktor_ref', 'no_faktur_ref');
    }

    public function down()
    {
        $this->renameReferenceColumn('no_faktur_ref', 'no_faktor_ref');
    }

    private function renameReferenceColumn(string $from, string $to): void
    {
        $columns = $this->db->query('SHOW COLUMNS FROM `retur_barang`')->getResultArray();
        $fields = \array_column($columns, 'Field');
        $hasFrom = \in_array($from, $fields, true);
        $hasTo = \in_array($to, $fields, true);

        if ($hasFrom && ! $hasTo) {
            $this->db->query(
                'ALTER TABLE `retur_barang` CHANGE COLUMN `' . $from . '` `' . $to . '` VARCHAR(50) NULL'
            );
            return;
        }

        if (! $hasTo || $hasFrom) {
            throw new RuntimeException('Kolom referensi faktur retur tidak sesuai dengan skema yang diharapkan.');
        }
    }
}
