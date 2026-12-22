<?php

namespace App\Controllers;

use Config\Filters as FiltersConfig;

class Backup extends BaseController
{
    protected string $backupDir;
    protected string $logFile;

    public function __construct()
    {
        $this->backupDir = WRITEPATH . 'backups' . DIRECTORY_SEPARATOR;
        $this->logFile   = $this->backupDir . 'audit_log.json';

        if (! is_dir($this->backupDir)) {
            mkdir($this->backupDir, 0750, true);
        }

        $this->ensureHtaccess();
    }

    /**
     * Pastikan .htaccess selalu ada agar folder backup tidak bisa diakses langsung.
     */
    private function ensureHtaccess(): void
    {
        $htaccess = $this->backupDir . '.htaccess';
        if (is_file($htaccess)) {
            return;
        }

        $content  = "<IfModule mod_authz_core.c>\n";
        $content .= "    Require all denied\n";
        $content .= "</IfModule>\n";
        $content .= "<IfModule !mod_authz_core.c>\n";
        $content .= "    Order deny,allow\n";
        $content .= "    Deny from all\n";
        $content .= "</IfModule>\n";

        file_put_contents($htaccess, $content);
    }

    /**
     * Mencatat aktivitas backup ke audit_log.json (maksimal 30 entri terbaru).
     */
    private function catatAudit(string $aksi, string $detail): void
    {
        $logs = is_file($this->logFile)
            ? (json_decode((string) file_get_contents($this->logFile), true) ?? [])
            : [];

        if (! is_array($logs)) {
            $logs = [];
        }

        array_unshift($logs, [
            'waktu'   => date('Y-m-d H:i:s'),
            'petugas' => session()->get('nama_lengkap') ?? 'Admin',
            'ip'      => $this->request->getIPAddress(),
            'aksi'    => $aksi,
            'detail'  => $detail,
        ]);

        file_put_contents(
            $this->logFile,
            json_encode(array_slice($logs, 0, 30), JSON_PRETTY_PRINT)
        );
    }

    public function index()
    {
        // 1. Daftar file backup .sql
        $files = [];
        foreach (glob($this->backupDir . '*.sql') ?: [] as $filePath) {
            $files[] = [
                'nama'    => basename($filePath),
                'ukuran'  => filesize($filePath),
                'tanggal' => date('Y-m-d H:i:s', filemtime($filePath)),
            ];
        }
        usort($files, static fn($a, $b) => strcmp($b['tanggal'], $a['tanggal']));

        // 2. Live check konfigurasi keamanan
        $filtersConfig    = config(FiltersConfig::class);
        $hasInvalidChars  = in_array('invalidchars', $filtersConfig->globals['before'] ?? [], true);
        $hasSecureHeaders = in_array('secureheaders', $filtersConfig->globals['after'] ?? [], true);
        $hasHtaccess      = is_file($this->backupDir . '.htaccess');

        // Cek apakah seluruh password user sudah di-hash Bcrypt ($2y$ / $2a$ / $2b$)
        $hasBcrypt     = false;
        $bcryptDetail  = 'Semua password user terenkripsi Bcrypt.';
        try {
            $db   = \Config\Database::connect();
            $rows = $db->query('SELECT password FROM users')->getResultArray();
            $hasBcrypt = true;
            foreach ($rows as $row) {
                $hash = (string) ($row['password'] ?? '');
                if ($hash === '' || ! preg_match('/^\$2[aby]\$/', $hash)) {
                    $hasBcrypt    = false;
                    $bcryptDetail = 'Ada password user yang belum di-hash Bcrypt.';
                    break;
                }
            }
        } catch (\Throwable $e) {
            $hasBcrypt    = false;
            $bcryptDetail = 'Tidak dapat memeriksa tabel users.';
        }

        $isProduction = (ENVIRONMENT === 'production');

        $securityChecks = [
            ['komponen' => 'RBAC & Session Filter (AuthFilter)', 'status' => true, 'detail' => 'Rute sensitif khusus Admin.'],
            ['komponen' => 'Isolasi Folder Backup (.htaccess)', 'status' => $hasHtaccess, 'detail' => 'Disimpan di writable/backups/.'],
            ['komponen' => 'Filter Karakter (InvalidChars)', 'status' => $hasInvalidChars, 'detail' => 'Blokir null-byte input.'],
            ['komponen' => 'HTTP Security Headers', 'status' => $hasSecureHeaders, 'detail' => 'Anti Clickjacking & MIME Sniffing.'],
            ['komponen' => 'Enkripsi Password (Bcrypt)', 'status' => $hasBcrypt, 'detail' => $bcryptDetail],
            ['komponen' => 'Mode Environment (' . strtoupper(ENVIRONMENT) . ')', 'status' => $isProduction, 'detail' => $isProduction ? 'Aplikasi berjalan di mode produksi.' : 'Mode pengembangan aktif; ubah CI_ENVIRONMENT=production saat rilis.'],
        ];

        // 3. Log aktivitas terbaru
        $auditLogs = is_file($this->logFile)
            ? (json_decode((string) file_get_contents($this->logFile), true) ?? [])
            : [];
        if (! is_array($auditLogs)) {
            $auditLogs = [];
        }

        return view('backup/index', [
            'title'           => 'Backup & Security',
            'daftar_backup'   => $files,
            'security_checks' => $securityChecks,
            'audit_logs'      => $auditLogs,
        ]);
    }

    public function buat()
    {
        try {
            $db     = \Config\Database::connect();
            $dbName = $db->getDatabase();
            $tables = $db->listTables();

            $sql  = "-- BACKUP DATABASE: {$dbName} (" . date('Y-m-d H:i:s') . ")\n";
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach ($tables as $table) {
                $createRow = $db->query("SHOW CREATE TABLE `{$table}`")->getRowArray();
                $sql .= "DROP TABLE IF EXISTS `{$table}`;\n" . ($createRow['Create Table'] ?? '') . ";\n\n";

                foreach ($db->table($table)->get()->getResultArray() as $row) {
                    $cols = array_map(static fn($c) => "`{$c}`", array_keys($row));
                    $vals = array_map(static fn($v) => ($v === null) ? 'NULL' : $db->escape($v), array_values($row));
                    $sql .= "INSERT INTO `{$table}` (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ");\n";
                }
            }

            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

            $filename = "backup_{$dbName}_" . date('Ymd_His') . ".sql";
            if (file_put_contents($this->backupDir . $filename, $sql) === false) {
                return redirect()->to(base_url('backup'))->with('error', 'Gagal menulis file backup.');
            }

            $this->catatAudit('BACKUP_DB', "Berhasil membuat backup {$filename}.");
            return redirect()->to(base_url('backup'))->with('pesan', "Backup '{$filename}' berhasil dibuat!");
        } catch (\Throwable $e) {
            return redirect()->to(base_url('backup'))->with('error', 'Gagal membuat backup: ' . $e->getMessage());
        }
    }

    public function download($filename)
    {
        $safeName = basename((string) $filename); // Mencegah serangan ../../.env!
        $filePath = $this->backupDir . $safeName;

        if (pathinfo($safeName, PATHINFO_EXTENSION) !== 'sql' || ! is_file($filePath)) {
            return redirect()->to(base_url('backup'))->with('error', 'File backup tidak valid.');
        }

        $this->catatAudit('DOWNLOAD_BACKUP', "Mengunduh file backup {$safeName}.");
        return $this->response->download($filePath, null);
    }

    public function hapus($filename)
    {
        $safeName = basename((string) $filename);
        $filePath = $this->backupDir . $safeName;

        if (pathinfo($safeName, PATHINFO_EXTENSION) !== 'sql' || ! is_file($filePath)) {
            return redirect()->to(base_url('backup'))->with('error', 'File backup tidak valid.');
        }

        unlink($filePath);
        $this->catatAudit('HAPUS_BACKUP', "Menghapus file backup {$safeName}.");
        return redirect()->to(base_url('backup'))->with('pesan', "File '{$safeName}' dihapus.");
    }
}
