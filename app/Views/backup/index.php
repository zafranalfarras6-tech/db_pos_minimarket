<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-shield-lock text-success me-2"></i>Backup Database &amp; Keamanan Sistem</h3>
        <p class="text-muted mb-0">Pembuatan cadangan database (.sql) di direktori aman serta pemantauan lapis keamanan aplikasi POS.</p>
    </div>
</div>

<!-- Notifikasi Flash Message -->
<?php if (session()->getFlashdata('pesan')): ?>
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
    <?= session()->getFlashdata('pesan') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- 1. Form Tombol Buat Backup dengan CSRF Token -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h5 class="fw-bold mb-1">Cadangkan Database</h5>
            <small class="text-muted">File <code>.sql</code> disimpan di <code>writable/backups/</code> (di luar folder public).</small>
        </div>
        <form action="<?= base_url('backup/buat') ?>" method="post" onsubmit="return confirm('Buat backup database sekarang?');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-success fw-semibold">
                <i class="bi bi-database-down me-2"></i>Buat Backup Database Sekarang
            </button>
        </form>
    </div>
</div>

<!-- 2. Tabel Daftar File Backup (.sql) -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-archive me-2"></i>Daftar Arsip Backup (writable/backups/)</h6>
        <span class="badge bg-primary-subtle text-primary"><?= count($daftar_backup) ?> File Tersimpan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 76px;">No</th>
                        <th>Nama File Backup</th>
                        <th>Waktu</th>
                        <th class="text-end">Ukuran</th>
                        <th class="text-center" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($daftar_backup)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada arsip backup. Klik tombol di atas untuk membuat backup pertama.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($daftar_backup as $idx => $file): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="font-monospace small fw-bold"><?= esc($file['nama']) ?></td>
                            <td><?= date('d/m/Y H:i:s', strtotime($file['tanggal'])) ?></td>
                            <td class="text-end"><?= number_format($file['ukuran'] / 1024, 2, ',', '.') ?> KB</td>
                            <td class="text-center">
                                <a href="<?= base_url('backup/download/' . urlencode($file['nama'])) ?>" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-download me-1"></i>Unduh
                                </a>
                                <a href="<?= base_url('backup/hapus/' . urlencode($file['nama'])) ?>" class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Hapus arsip <?= esc($file['nama'], 'js') ?>?');">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- 3. Panel Status Keamanan Sistem (Security Audit) -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-patch-check me-2 text-success"></i>Status Keamanan Sistem (Security Audit)</h6>
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($security_checks as $chk): ?>
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold small"><?= esc($chk['komponen']) ?></span>
                        <?php if ($chk['status']): ?>
                            <span class="badge bg-success-subtle text-success">Aman</span>
                        <?php else: ?>
                            <span class="badge bg-warning-subtle text-warning-emphasis">Perhatian</span>
                        <?php endif; ?>
                    </div>
                    <small class="text-muted"><?= esc($chk['detail']) ?></small>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 4. Panel Log Aktivitas Backup Terbaru -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Log Aktivitas Terbaru</h6>
            </div>
            <ul class="list-group list-group-flush">
                <?php if (empty($audit_logs)): ?>
                    <li class="list-group-item text-center text-muted py-4">Belum ada aktivitas backup.</li>
                <?php else: ?>
                    <?php foreach (array_slice($audit_logs, 0, 8) as $log): ?>
                    <li class="list-group-item">
                        <strong><?= esc($log['aksi'] ?? '-') ?></strong> &mdash; <?= esc($log['waktu'] ?? '-') ?><br>
                        <small><?= esc($log['detail'] ?? '-') ?> (Oleh: <?= esc($log['petugas'] ?? '-') ?> | IP: <?= esc($log['ip'] ?? '-') ?>)</small>
                    </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
