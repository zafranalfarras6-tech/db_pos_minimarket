<!-- 1. WARISI TEMPLATE INDUK (Wajib di Baris 1) -->
<?= $this->extend('layout/template') ?>

<!-- 2. BUKA SECTION KONTEN -->
<?= $this->section('content') ?>

<div class="card card-custom p-4 text-white" style="background:#0f172a;">
    <span class="badge bg-warning text-dark mb-2">Universitas Jayanusa</span>
    <h3 class="fw-bold"><i class="bi bi-shop text-warning me-2"></i> <?= $header ?></h3>
    <p class="text-light opacity-75"><?= $deskripsi ?></p>
    <div class="mt-3">
        <span class="badge bg-success"><i class="bi bi-wifi-off me-1"></i> 100% Offline Ready</span>
    </div>
</div>

<!-- 3. TUTUP SECTION KONTEN -->
<?= $this->endSection() ?>