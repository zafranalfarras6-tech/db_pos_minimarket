<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold"><i class="bi bi-tags"></i> Master Kategori</h3>
    <a href="<?= base_url('kategori/tambah') ?>" class="btn btn-primary">Tambah Kategori</a>
</div>

<!-- Notifikasi Flash Message -->
<?php if (session()->getFlashdata('pesan')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= session()->getFlashdata('pesan') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 76px;">No</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th class="text-center" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftar_kategori)): ?>
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">Belum ada data kategori.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($daftar_kategori as $idx => $kat): ?>
                    <tr>
                        <td><?= $idx + 1 ?></td>
                        <td class="fw-bold"><?= esc($kat['nama_kategori']) ?></td>
                       <td><?= esc($kat['keterangan'] ?? '-') ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('kategori/edit/' . $kat['id_kategori']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= base_url('kategori/hapus/' . $kat['id_kategori']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus kategori ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>