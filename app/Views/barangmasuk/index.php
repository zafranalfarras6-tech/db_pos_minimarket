<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Barang Masuk (Restock)</h4>
        <?php if (session('role') === 'admin') : ?>
            <a href="<?= base_url('barang-masuk/tambah') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Catat Barang Masuk
            </a>
        <?php endif; ?>
    </div>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('pesan')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- 4 Kartu KPI -->
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card border-primary h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Pengadaan</div>
                    <h5 class="mb-1"><?= number_format((int) ($total_semua ?? 0), 0, ',', '.') ?> Faktur</h5>
                    <small class="text-muted">Total unit: <?= number_format((int) ($total_unit ?? 0), 0, ',', '.') ?></small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success h-100">
                <div class="card-body">
                    <div class="text-muted small">Nilai Pembelian</div>
                    <h5 class="mb-0">Rp <?= number_format((float) ($total_biaya_semua ?? 0), 0, ',', '.') ?></h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning h-100">
                <div class="card-body">
                    <div class="text-muted small">Segera Expired (&le; 30 Hari)</div>
                    <h5 class="mb-0 text-warning"><?= (int) ($countNearExpired ?? 0) ?> SKU</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-danger h-100">
                <div class="card-body">
                    <div class="text-muted small">Sudah Kadaluarsa</div>
                    <h5 class="mb-0 text-danger"><?= (int) ($countExpired ?? 0) ?> SKU</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Filter GET -->
    <form method="get" action="<?= base_url('barang-masuk') ?>" class="card card-body mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Pencarian</label>
                <input type="text" name="cari" class="form-control"
                       placeholder="No. faktur, nama produk, barcode, supplier..."
                       value="<?= esc($keyword ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tgl_awal" class="form-control" value="<?= esc($tglAwal ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" class="form-control" value="<?= esc($tglAkhir ?? '') ?>">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <a href="<?= base_url('barang-masuk') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <!-- Tabel Data -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>No. Faktur</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Supplier</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-end">Total Biaya</th>
                        <th>Expired</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (! empty($daftarMasuk)) : ?>
                        <?php $no = $nomorMulai ?? 1; ?>
                        <?php foreach ($daftarMasuk as $item) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= esc($item['no_faktur']) ?></strong></td>
                                <td><?= esc($item['tanggal_masuk']) ?></td>
                                <td>
                                    <div><?= esc($item['nama_produk']) ?></div>
                                    <small class="text-muted"><?= esc($item['barcode']) ?></small>
                                </td>
                                <td><?= esc($item['nama_supplier']) ?></td>
                                <td class="text-end"><?= (int) $item['jumlah'] ?> <?= esc($item['satuan'] ?? '') ?></td>
                                <td class="text-end">Rp <?= number_format((float) $item['total_biaya'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if (! empty($item['tgl_expired'])) : ?>
                                        <?php
                                        $expDate = new \DateTime($item['tgl_expired']);
                                        $today   = new \DateTime(date('Y-m-d'));
                                        $days    = (int) $today->diff($expDate)->format('%r%a');
                                        ?>
                                        <?php if ($today > $expDate) : ?>
                                            <span class="badge bg-danger">Expired</span>
                                        <?php elseif ($days <= 30) : ?>
                                            <span class="badge bg-warning text-dark">H-<?= $days ?> Hari</span>
                                        <?php else : ?>
                                            <span class="badge bg-success"><?= $expDate->format('d/m/y') ?></span>
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <span class="badge bg-secondary">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <button type="button"
                                            class="btn btn-sm btn-info btn-detail-masuk"
                                            data-id="<?= (int) $item['id_masuk'] ?>"
                                            title="Detail Faktur">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    <?php if (session('role') === 'admin') : ?>
                                        <a href="<?= base_url('barang-masuk/edit/' . (int) $item['id_masuk']) ?>"
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= base_url('barang-masuk/hapus/' . (int) $item['id_masuk']) ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Yakin ingin menghapus transaksi <?= esc($item['no_faktur']) ?>? Stok akan disesuaikan.')"
                                           title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Belum ada data barang masuk.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($pager)) : ?>
            <div class="card-footer">
                <?= $pager->links('barang_masuk', 'default_full') ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Detail AJAX -->
<div class="modal fade" id="modalDetailMasuk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Transaksi Barang Masuk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="modalDetailBody">
                <p class="text-muted mb-0">Memuat data...</p>
            </div>
        </div>
    </div>
</div>

<script>
const modalEl  = document.getElementById('modalDetailMasuk');
const modalBody = document.getElementById('modalDetailBody');
const bsModal  = new bootstrap.Modal(modalEl);

document.querySelectorAll('.btn-detail-masuk').forEach((btn) => {
    btn.addEventListener('click', function () {
        const idMasuk = this.dataset.id;
        modalBody.innerHTML = '<p class="text-muted mb-0">Memuat data...</p>';
        bsModal.show();

        fetch(`<?= base_url('barang-masuk/detail/') ?>${idMasuk}`)
            .then((response) => response.json().then((data) => ({ ok: response.ok, data })))
            .then(({ ok, data: res }) => {
                if (!ok || !res.status) {
                    modalBody.innerHTML = `<div class="alert alert-danger mb-0">${res.message ?? 'Data tidak ditemukan.'}</div>`;
                    return;
                }

                const d = res.data;
                modalBody.innerHTML = `
                    <table class="table table-sm table-bordered mb-0">
                        <tr><th width="35%">No. Faktur</th><td>${d.no_faktur}</td></tr>
                        <tr><th>Tanggal Masuk</th><td>${d.tanggal_masuk}</td></tr>
                        <tr><th>Supplier</th><td>${d.nama_supplier ?? '-'} (${d.telp_supplier ?? '-'})</td></tr>
                        <tr><th>Kontak Supplier</th><td>${d.kontak_supplier ?? '-'}</td></tr>
                        <tr><th>Produk</th><td>${d.nama_produk ?? '-'} (${d.barcode ?? '-'})</td></tr>
                        <tr><th>Jumlah Masuk</th><td>${d.jumlah} ${d.satuan ?? ''}</td></tr>
                        <tr><th>Stok Saat Ini</th><td>${d.stok_sekarang ?? 0} ${d.satuan ?? ''}</td></tr>
                        <tr><th>Harga Beli Satuan</th><td>Rp ${Number(d.harga_beli ?? 0).toLocaleString('id-ID')}</td></tr>
                        <tr><th>Total Biaya</th><td>Rp ${Number(d.total_biaya ?? 0).toLocaleString('id-ID')}</td></tr>
                        <tr><th>Tanggal Expired</th><td>${d.tgl_expired ?? '-'}</td></tr>
                        <tr><th>Keterangan</th><td>${d.keterangan ?? '-'}</td></tr>
                        <tr><th>Petugas</th><td>${d.nama_petugas ?? '-'}</td></tr>
                    </table>
                `;
            })
            .catch(() => {
                modalBody.innerHTML = '<div class="alert alert-danger mb-0">Gagal memuat detail transaksi.</div>';
            });
    });
});
</script>
<?= $this->endSection() ?>