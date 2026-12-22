<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Stock Opname &amp; Penyesuaian Stok</h4>
    <?php if (session('role') === 'admin') : ?>
        <a href="<?= base_url('transaksi/stock-opname/tambah') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Catat Stock Opname
        </a>
    <?php endif ?>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-primary h-100"><div class="card-body">
            <div class="text-muted small">Total Catatan</div>
            <h5><?= number_format((int) ($total_opname ?? 0), 0, ',', '.') ?> Opname</h5>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-danger h-100"><div class="card-body">
            <div class="text-muted small">Stok Kurang</div>
            <h5><?= number_format((int) ($total_minus ?? 0), 0, ',', '.') ?> Catatan</h5>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-info h-100"><div class="card-body">
            <div class="text-muted small">Stok Lebih</div>
            <h5><?= number_format((int) ($total_plus ?? 0), 0, ',', '.') ?> Catatan</h5>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card border-success h-100"><div class="card-body">
            <div class="text-muted small">Akumulasi Nilai Selisih (HPP)</div>
            <h5>Rp <?= number_format((float) ($total_nilai_selisih ?? 0), 0, ',', '.') ?></h5>
        </div></div>
    </div>
</div>

<form method="get" action="<?= base_url('transaksi/stock-opname') ?>" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="cari" class="form-label">Pencarian</label>
            <input id="cari" type="search" name="cari" class="form-control" value="<?= esc($cari ?? '') ?>" placeholder="No. opname, produk, barcode, alasan...">
        </div>
        <div class="col-md-2">
            <label for="status_selisih" class="form-label">Kondisi Selisih</label>
            <select id="status_selisih" name="status_selisih" class="form-select">
                <option value="">Semua</option>
                <option value="minus" <?= ($status_selisih ?? '') === 'minus' ? 'selected' : '' ?>>Stok kurang</option>
                <option value="plus" <?= ($status_selisih ?? '') === 'plus' ? 'selected' : '' ?>>Stok lebih</option>
                <option value="cocok" <?= ($status_selisih ?? '') === 'cocok' ? 'selected' : '' ?>>Cocok</option>
            </select>
        </div>
        <div class="col-md-2">
            <label for="tgl_awal" class="form-label">Tanggal Awal</label>
            <input id="tgl_awal" type="date" name="tgl_awal" class="form-control" value="<?= esc($tgl_awal ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label for="tgl_akhir" class="form-label">Tanggal Akhir</label>
            <input id="tgl_akhir" type="date" name="tgl_akhir" class="form-control" value="<?= esc($tgl_akhir ?? '') ?>">
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button class="btn btn-dark w-100" type="submit">Filter</button>
            <a class="btn btn-outline-secondary" href="<?= base_url('transaksi/stock-opname') ?>">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>No. Opname</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th class="text-end">Stok Sistem</th>
                    <th class="text-end">Stok Fisik</th>
                    <th class="text-end">Selisih</th>
                    <th class="text-end">Nilai (HPP)</th>
                    <th>Petugas</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (! empty($daftar_opname)) : ?>
                <?php $no = $nomor_mulai ?? 1 ?>
                <?php foreach ($daftar_opname as $item) : ?>
                    <?php $selisih = (int) $item['selisih'] ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= esc($item['no_opname']) ?></strong></td>
                        <td><?= esc($item['tanggal_opname']) ?></td>
                        <td>
                            <?= esc($item['nama_produk'] ?? '-') ?>
                            <?php if (! empty($item['barcode'])) : ?>
                                <br><small class="text-muted"><?= esc($item['barcode']) ?></small>
                            <?php endif ?>
                        </td>
                        <td class="text-end"><?= number_format((int) $item['stok_sistem'], 0, ',', '.') ?> <?= esc($item['satuan'] ?? '') ?></td>
                        <td class="text-end"><?= number_format((int) $item['stok_fisik'], 0, ',', '.') ?> <?= esc($item['satuan'] ?? '') ?></td>
                        <td class="text-end">
                            <?php if ($selisih < 0) : ?>
                                <span class="badge bg-danger"><?= $selisih ?></span>
                            <?php elseif ($selisih > 0) : ?>
                                <span class="badge bg-primary">+<?= $selisih ?></span>
                            <?php else : ?>
                                <span class="badge bg-success">0</span>
                            <?php endif ?>
                        </td>
                        <td class="text-end">Rp <?= number_format((float) $item['nilai_selisih'], 0, ',', '.') ?></td>
                        <td><?= esc($item['nama_petugas'] ?? '-') ?></td>
                        <td class="text-center text-nowrap">
                            <button type="button" class="btn btn-sm btn-info btn-detail-opname" data-id="<?= (int) $item['id_opname'] ?>" title="Lihat detail">
                                <i class="bi bi-eye"></i>
                            </button>
                            <?php if (session('role') === 'admin') : ?>
                                <form method="post" action="<?= base_url('transaksi/stock-opname/hapus/' . (int) $item['id_opname']) ?>" class="d-inline" onsubmit="return confirm('Batalkan opname ini dan kembalikan penyesuaian stok?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger" title="Batalkan opname">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else : ?>
                <tr><td colspan="10" class="text-center py-4 text-muted">Belum ada data stock opname.</td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
    <?php if (isset($pager)) : ?>
        <div class="card-footer"><?= $pager->links('opname', 'default_full') ?></div>
    <?php endif ?>
</div>

<div class="modal fade" id="modalDetailOpname" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Stock Opname</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="modalDetailOpnameBody">Memuat data...</div>
        </div>
    </div>
</div>

<script>
function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (character) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[character];
    });
}

document.querySelectorAll('.btn-detail-opname').forEach(function (button) {
    button.addEventListener('click', function () {
        const body = document.getElementById('modalDetailOpnameBody');
        const modal = new bootstrap.Modal(document.getElementById('modalDetailOpname'));
        body.textContent = 'Memuat data...';
        modal.show();

        fetch('<?= base_url('transaksi/stock-opname/detail/') ?>' + encodeURIComponent(this.dataset.id))
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Gagal memuat detail stock opname.');
                }
                return response.json();
            })
            .then(function (result) {
                if (!result.status) {
                    throw new Error(result.message || 'Data tidak ditemukan.');
                }

                const d = result.data;
                const selisih = Number(d.selisih || 0);
                const detail = [
                    ['No. Opname', d.no_opname],
                    ['Tanggal', d.tanggal_opname],
                    ['Produk', (d.nama_produk || '-') + ' (' + (d.barcode || '-') + ')'],
                    ['Stok Sistem', d.stok_sistem + ' ' + (d.satuan || '')],
                    ['Stok Fisik', d.stok_fisik + ' ' + (d.satuan || '')],
                    ['Selisih', (selisih > 0 ? '+' : '') + selisih + ' ' + (d.satuan || '')],
                    ['Harga Beli', 'Rp ' + Number(d.harga_beli || 0).toLocaleString('id-ID')],
                    ['Nilai Selisih', 'Rp ' + Number(d.nilai_selisih || 0).toLocaleString('id-ID')],
                    ['Expired Saat Opname', d.tgl_expired_baru || '-'],
                    ['Expired Produk Saat Ini', d.tgl_expired_sekarang || '-'],
                    ['Alasan', d.alasan],
                    ['Petugas', d.nama_petugas || '-']
                ];

                body.innerHTML = '<table class="table table-bordered table-sm mb-0">' +
                    detail.map(function (row) {
                        return '<tr><th style="width:35%">' + escapeHtml(row[0]) +
                            '</th><td>' + escapeHtml(row[1]) + '</td></tr>';
                    }).join('') +
                    '</table>';
            })
            .catch(function (error) {
                body.innerHTML = '<div class="alert alert-danger mb-0">' + escapeHtml(error.message) + '</div>';
            });
    });
});
</script>
<?= $this->endSection() ?>
