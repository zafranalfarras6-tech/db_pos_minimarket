<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Manajemen Pengguna</h4>
    <a href="<?= base_url('user/tambah') ?>" class="btn btn-primary">
        <i class="bi bi-person-plus"></i> Tambah Pengguna
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (! empty($daftar_user)) : ?>
                <?php foreach ($daftar_user as $user) : ?>
                    <tr>
                        <td><?= (int) $user['id_user'] ?></td>
                        <td><?= esc($user['nama_lengkap']) ?></td>
                        <td><?= esc($user['username']) ?></td>
                        <td><span class="badge bg-secondary"><?= esc(ucfirst($user['role'] ?? '')) ?></span></td>
                        <td class="text-center text-nowrap">
                            <a href="<?= base_url('user/edit/' . (int) $user['id_user']) ?>"
                                class="btn btn-sm btn-warning" title="Edit pengguna">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if ((int) $user['id_user'] !== (int) session()->get('id_user')) : ?>
                                <form method="post" action="<?= base_url('user/hapus/' . (int) $user['id_user']) ?>"
                                    class="d-inline" onsubmit="return confirm('Hapus akun pengguna ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus pengguna">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else : ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pengguna.</td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
