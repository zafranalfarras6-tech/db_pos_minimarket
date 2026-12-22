<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-1">Master Data Supplier</h4>
        <small class="text-muted"><?= number_format((int) $total_supplier, 0, ',', '.') ?> supplier terdaftar</small>
    </div>
    <?php if (session('role') === 'admin') : ?>
        <a href="<?= base_url('supplier/tambah') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Supplier
        </a>
    <?php endif ?>
</div>

<form method="get" action="<?= base_url('supplier') ?>" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-9">
            <label for="cari" class="form-label">Cari Supplier</label>
            <input id="cari" type="search" name="cari" class="form-control"
                value="<?= esc($cari) ?>" placeholder="Nama, alamat, kontak, atau nomor telepon">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-dark w-100">Cari</button>
            <a href="<?= base_url('supplier') ?>" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Supplier</th>
                    <th>Alamat</th>
                    <th>Nomor Telepon</th>
                    <th>Kontak</th>
                    <?php if (session('role') === 'admin') : ?>
                        <th class="text-center">Aksi</th>
                    <?php endif ?>
                </tr>
            </thead>
            <tbody>
            <?php if (! empty($daftar_supplier)) : ?>
                <?php $no = $nomor_mulai ?>
                <?php foreach ($daftar_supplier as $supplier) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="fw-semibold"><?= esc($supplier['nama_supplier']) ?></td>
                        <td><?= esc($supplier['alamat_supplier']) ?></td>
                        <td><?= esc($supplier['no_hp_supplier'] ?? '-') ?></td>
                        <td><?= esc($supplier['nama_kontak'] ?? '-') ?></td>
                        <?php if (session('role') === 'admin') : ?>
                            <td class="text-center text-nowrap">
                                <a href="<?= base_url('supplier/edit/' . (int) $supplier['id_supplier']) ?>"
                                    class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" action="<?= base_url('supplier/hapus/' . (int) $supplier['id_supplier']) ?>"
                                    class="d-inline" onsubmit="return confirm('Hapus supplier ini? Catatan retur terkait akan tetap tersimpan tanpa nama supplier.')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        <?php endif ?>
                    </tr>
                <?php endforeach ?>
            <?php else : ?>
                <tr>
                    <td colspan="<?= session('role') === 'admin' ? 6 : 5 ?>" class="text-center text-muted py-4">
                        <?= $cari !== '' ? 'Supplier tidak ditemukan.' : 'Belum ada data supplier.' ?>
                    </td>
                </tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
    <?php if (isset($pager)) : ?>
        <div class="card-footer"><?= $pager->links('supplier', 'default_full') ?></div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
