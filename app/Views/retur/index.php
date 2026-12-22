<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Retur Barang</h4>
    <a href="<?= base_url('transaksi/retur/tambah') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Catat Retur Barang
    </a>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-danger h-100"><div class="card-body">
            <div class="text-muted small">Retur ke Supplier</div>
            <h5><?= number_format((int) ($countSupplier ?? 0), 0, ',', '.') ?> Nota</h5>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-primary h-100"><div class="card-body">
            <div class="text-muted small">Retur dari Pelanggan</div>
            <h5><?= number_format((int) ($countPelanggan ?? 0), 0, ',', '.') ?> Nota</h5>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-success h-100"><div class="card-body">
            <div class="text-muted small">Akumulasi Nilai Retur</div>
            <h5>Rp <?= number_format((float) ($totalNilai ?? 0), 0, ',', '.') ?></h5>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning h-100"><div class="card-body">
            <div class="text-muted small">Menunggu Pengganti</div>
            <h5><?= number_format((int) ($countMenunggu ?? 0), 0, ',', '.') ?> Nota</h5>
        </div></div>
    </div>
</div>

<form method="get" action="<?= base_url('transaksi/retur') ?>" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Pencarian</label>
            <input type="text" name="cari" class="form-control" value="<?= esc($keyword ?? '') ?>" placeholder="No retur, produk, supplier, faktur...">
        </div>
        <div class="col-md-2">
            <label class="form-label">Jenis Retur</label>
            <select name="jenis" class="form-select">
                <option value="">Semua</option>
                <option value="retur_supplier" <?= ($jenis ?? '') === 'retur_supplier' ? 'selected' : '' ?>>Ke Supplier</option>
                <option value="retur_pelanggan" <?= ($jenis ?? '') === 'retur_pelanggan' ? 'selected' : '' ?>>Dari Pelanggan</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Tanggal Awal</label>
            <input type="date" name="tgl_awal" class="form-control" value="<?= esc($tglAwal ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Tanggal Akhir</label>
            <input type="date" name="tgl_akhir" class="form-control" value="<?= esc($tglAkhir ?? '') ?>">
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button class="btn btn-dark w-100" type="submit">Filter</button>
            <a class="btn btn-outline-secondary" href="<?= base_url('transaksi/retur') ?>">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>No. Retur</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Jenis / Pihak</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-end">Nilai</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (! empty($daftarRetur)) : ?>
                <?php $no = $nomorMulai ?? 1 ?>
                <?php foreach ($daftarRetur as $item) : ?>
                    <?php $supplier = $item['jenis_retur'] === 'retur_supplier'; ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= esc($item['no_retur']) ?></strong></td>
                        <td><?= esc($item['tanggal_retur']) ?></td>
                        <td><?= esc($item['nama_produk'] ?? '-') ?></td>
                        <td>
                            <?php if ($supplier) : ?>
                                <span class="badge bg-danger">Ke Supplier</span><br>
                                <small><?= esc($item['nama_supplier'] ?? '-') ?></small>
                            <?php else : ?>
                                <span class="badge bg-primary">Dari Pelanggan</span>
                            <?php endif ?>
                        </td>
                        <td class="text-end">
                            <?= $supplier ? '-' : '+' ?><?= (int) $item['jumlah'] ?> <?= esc($item['satuan'] ?? '') ?>
                        </td>
                        <td class="text-end">Rp <?= number_format((float) $item['total_nilai'], 0, ',', '.') ?></td>
                        <td>
                            <?php if ($item['status'] === 'selesai') : ?>
                                <span class="badge bg-success">Selesai</span>
                            <?php else : ?>
                                <span class="badge bg-warning text-dark">Menunggu Pengganti</span>
                            <?php endif ?>
                        </td>
                        <td class="text-center text-nowrap">
                            <button type="button" class="btn btn-sm btn-info btn-detail-retur" data-id="<?= (int) $item['id_retur'] ?>">
                                <i class="bi bi-eye"></i>
                            </button>
                            <?php if (session('role') === 'admin') : ?>
                                <?php if ($item['status'] !== 'selesai') : ?>
                                    <a href="<?= base_url('transaksi/retur/selesai/' . (int) $item['id_retur']) ?>"
                                       class="btn btn-sm btn-success" title="Tandai selesai">
                                        <i class="bi bi-check-circle"></i>
                                    </a>
                                <?php endif ?>
                                <a href="<?= base_url('transaksi/retur/hapus/' . (int) $item['id_retur']) ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Batalkan nota retur ini dan kembalikan efek stok?')"
                                   title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else : ?>
                <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada data retur barang.</td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
    <?php if (isset($pager)) : ?>
        <div class="card-footer"><?= $pager->links('retur', 'default_full') ?></div>
    <?php endif ?>
</div>

<div class="modal fade" id="modalDetailRetur" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Retur Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalDetailReturBody">Memuat data...</div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.btn-detail-retur').forEach(function (button) {
    button.addEventListener('click', function () {
        const id = this.dataset.id;
        const body = document.getElementById('modalDetailReturBody');
        body.innerHTML = '<p class="text-muted mb-0">Memuat data...</p>';
        new bootstrap.Modal(document.getElementById('modalDetailRetur')).show();
        fetch('<?= base_url('transaksi/retur/detail/') ?>' + id)
            .then(response => response.json())
            .then(result => {
                if (!result.status) {
                    body.innerHTML = '<div class="alert alert-danger mb-0">' + (result.message || 'Data tidak ditemukan.') + '</div>';
                    return;
                }
                const d = result.data;
                body.innerHTML = `
                    <table class="table table-bordered table-sm mb-0">
                        <tr><th width="35%">No. Retur</th><td>${d.no_retur}</td></tr>
                        <tr><th>Tanggal</th><td>${d.tanggal_retur}</td></tr>
                        <tr><th>Jenis Retur</th><td>${d.jenis_retur === 'retur_supplier' ? 'Retur ke Supplier' : 'Retur dari Pelanggan'}</td></tr>
                        <tr><th>Produk</th><td>${d.nama_produk || '-'} (${d.barcode || '-'})</td></tr>
                        <tr><th>Supplier</th><td>${d.nama_supplier || '-'}</td></tr>
                        <tr><th>Nomor Faktur/Struk</th><td>${d.no_faktur_ref || '-'}</td></tr>
                        <tr><th>Jumlah</th><td>${d.jumlah} ${d.satuan || ''}</td></tr>
                        <tr><th>Harga Satuan</th><td>Rp ${Number(d.harga_satuan).toLocaleString('id-ID')}</td></tr>
                        <tr><th>Total Nilai</th><td>Rp ${Number(d.total_nilai).toLocaleString('id-ID')}</td></tr>
                        <tr><th>Alasan</th><td>${d.alasan}</td></tr>
                        <tr><th>Status</th><td>${d.status}</td></tr>
                        <tr><th>Petugas</th><td>${d.nama_petugas || '-'}</td></tr>
                    </table>`;
            });
    });
});
</script>
<?= $this->endSection() ?>
