<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Edit Pengguna</h4>
    <a href="<?= base_url('user') ?>" class="btn btn-secondary">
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
        <form method="post" action="<?= base_url('user/update/' . (int) $user['id_user']) ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input id="nama_lengkap" name="nama_lengkap" type="text" maxlength="100"
                        class="form-control" value="<?= esc(old('nama_lengkap', $user['nama_lengkap'])) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="username" class="form-label">Username</label>
                    <input id="username" name="username" type="text" maxlength="255"
                        class="form-control" value="<?= esc(old('username', $user['username'])) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="password" class="form-label">Password Baru (opsional)</label>
                    <input id="password" name="password" type="password" minlength="8" maxlength="255"
                        class="form-control" autocomplete="new-password">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
                </div>
                <div class="col-md-6">
                    <label for="password_confirm" class="form-label">Konfirmasi Password Baru</label>
                    <input id="password_confirm" name="password_confirm" type="password" minlength="8" maxlength="255"
                        class="form-control" autocomplete="new-password">
                </div>
                <div class="col-md-6">
                    <label for="role" class="form-label">Role</label>
                    <select id="role" name="role" class="form-select" required>
                        <?php foreach (['admin' => 'Admin', 'kasir' => 'Kasir', 'pimpinan' => 'Pimpinan'] as $value => $label) : ?>
                            <option value="<?= esc($value) ?>" <?= old('role', $user['role']) === $value ? 'selected' : '' ?>>
                                <?= esc($label) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Simpan Perubahan
                </button>
                <a href="<?= base_url('user') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
