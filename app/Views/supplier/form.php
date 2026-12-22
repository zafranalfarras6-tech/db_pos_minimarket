<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><?= $is_edit ? 'Edit Supplier' : 'Tambah Supplier' ?></h4>
    <a href="<?= base_url('supplier') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<?php if (session('errors')) : ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session('errors') as $error) : ?>
                <li><?= esc($error) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post" action="<?= esc($action, 'attr') ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_supplier" class="form-label">Nama Supplier</label>
                    <input id="nama_supplier" name="nama_supplier" type="text" maxlength="100"
                        class="form-control" value="<?= esc(old('nama_supplier', $supplier['nama_supplier'] ?? '')) ?>" required autofocus>
                </div>
                <div class="col-md-6">
                    <label for="nama_kontak" class="form-label">Nama Kontak (opsional)</label>
                    <input id="nama_kontak" name="nama_kontak" type="text" maxlength="100"
                        class="form-control" value="<?= esc(old('nama_kontak', $supplier['nama_kontak'] ?? '')) ?>">
                </div>
                <div class="col-12">
                    <label for="alamat_supplier" class="form-label">Alamat</label>
                    <textarea id="alamat_supplier" name="alamat_supplier" class="form-control" maxlength="255"
                        rows="3" required><?= esc(old('alamat_supplier', $supplier['alamat_supplier'] ?? '')) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label for="no_hp_supplier" class="form-label">Nomor Telepon (opsional)</label>
                    <input id="no_hp_supplier" name="no_hp_supplier" type="tel" maxlength="20"
                        class="form-control" value="<?= esc(old('no_hp_supplier', $supplier['no_hp_supplier'] ?? '')) ?>">
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> <?= $is_edit ? 'Simpan Perubahan' : 'Simpan Supplier' ?>
                </button>
                <a href="<?= base_url('supplier') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
