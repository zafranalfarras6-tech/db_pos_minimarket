<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0">Laporan Penjualan &amp; Kinerja Keuangan</h4>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-primary"
            href="<?= base_url('laporan/penjualan/cetak') ?>?<?= http_build_query(['tgl_awal' => $tgl_awal, 'tgl_akhir' => $tgl_akhir, 'id_user' => $id_user]) ?>"
            target="_blank" rel="noopener">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </a>
        <a class="btn btn-success"
            href="<?= base_url('laporan/penjualan/export-excel') ?>?<?= http_build_query(['tgl_awal' => $tgl_awal, 'tgl_akhir' => $tgl_akhir, 'id_user' => $id_user]) ?>">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
    </div>
</div>

<form method="get" action="<?= base_url('laporan/penjualan') ?>" class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="tgl_awal" class="form-label">Tanggal Awal</label>
                <input type="date" class="form-control" id="tgl_awal" name="tgl_awal" value="<?= esc($tgl_awal) ?>">
            </div>
            <div class="col-md-3">
                <label for="tgl_akhir" class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir" value="<?= esc($tgl_akhir) ?>">
            </div>
            <div class="col-md-4">
                <label for="id_user" class="form-label">Petugas Kasir</label>
                <select class="form-select" id="id_user" name="id_user">
                    <option value="0">Semua Kasir</option>
                    <?php foreach ($daftarKasir as $kasir) : ?>
                        <option value="<?= (int) $kasir['id_user'] ?>" <?= $id_user === (int) $kasir['id_user'] ? 'selected' : '' ?>>
                            <?= esc($kasir['nama_lengkap']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i> Terapkan
                </button>
            </div>
        </div>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card border-primary h-100"><div class="card-body">
            <span class="text-muted small">Total Transaksi</span>
            <h4 class="fw-bold mb-0"><?= number_format((int) $ringkasan['total_transaksi'], 0, ',', '.') ?></h4>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-success h-100"><div class="card-body">
            <span class="text-muted small">Pendapatan Bersih</span>
            <h4 class="text-success fw-bold mb-0">Rp <?= number_format((float) $ringkasan['pendapatan_bersih'], 0, ',', '.') ?></h4>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-warning h-100"><div class="card-body">
            <span class="text-muted small">Estimasi Modal / HPP</span>
            <h4 class="text-warning fw-bold mb-0">Rp <?= number_format((float) $ringkasan['total_modal'], 0, ',', '.') ?></h4>
        </div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-info h-100"><div class="card-body">
            <span class="text-muted small">Laba Kotor</span>
            <h4 class="text-info fw-bold mb-0">Rp <?= number_format((float) $ringkasan['laba_kotor'], 0, ',', '.') ?></h4>
        </div></div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between">
        <h5 class="mb-0 fw-bold">Data Penjualan</h5>
        <span class="text-muted"><?= date('d/m/Y', strtotime($tgl_awal)) ?> - <?= date('d/m/Y', strtotime($tgl_akhir)) ?></span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>No. Faktur</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th class="text-end">Omzet Kotor</th>
                    <th class="text-end">Diskon</th>
                    <th class="text-end">Pendapatan Bersih</th>
                    <th class="text-end">Laba Kotor</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (! empty($laporan)) : ?>
                <?php $no = 1 ?>
                <?php foreach ($laporan as $row) : ?>
                    <?php
                    $modal = (float) ($row['total_modal'] ?? 0);
                    $bersih = (float) $row['total_bersih'];
                    $laba = $bersih - $modal;
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= esc($row['no_faktur']) ?></strong></td>
                        <td><?= esc(date('d/m/Y H:i', strtotime($row['tanggal']))) ?></td>
                        <td><?= esc($row['nama_kasir'] ?? 'Petugas') ?></td>
                        <td class="text-end">Rp <?= number_format((float) $row['total_kotor'], 0, ',', '.') ?></td>
                        <td class="text-end">Rp <?= number_format((float) $row['diskon'], 0, ',', '.') ?></td>
                        <td class="text-end">Rp <?= number_format($bersih, 0, ',', '.') ?></td>
                        <td class="text-end">Rp <?= number_format($laba, 0, ',', '.') ?></td>
                        <td class="text-center text-nowrap">
                            <button type="button" class="btn btn-outline-primary btn-sm btn-detail"
                                data-id="<?= (int) $row['Id_penjualan'] ?>">
                                <i class="bi bi-eye"></i> Detail
                            </button>
                            <a href="<?= base_url('kasir/struk/' . (int) $row['Id_penjualan']) ?>" target="_blank"
                                rel="noopener" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-printer"></i> Struk
                            </a>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else : ?>
                <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada transaksi pada periode tersebut.</td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div id="detailLoading" class="text-center text-muted py-3">Memuat data...</div>
                <div id="detailContent" class="d-none">
                    <div class="row mb-3">
                        <div class="col-md-6"><strong>Faktur:</strong> <span id="detailFaktur"></span></div>
                        <div class="col-md-6"><strong>Kasir:</strong> <span id="detailKasir"></span></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead><tr><th>Produk</th><th>Barcode</th><th>Satuan</th><th class="text-end">Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
                            <tbody id="detailItems"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.btn-detail').forEach(function (button) {
    button.addEventListener('click', async function () {
        const id = this.dataset.id;
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('detailModal'));
        document.getElementById('detailLoading').classList.remove('d-none');
        document.getElementById('detailContent').classList.add('d-none');
        modal.show();

        try {
            const response = await fetch('<?= base_url('laporan/penjualan/detail') ?>/' + id, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!response.ok) throw new Error('Data transaksi tidak dapat dimuat.');
            const data = await response.json();
            document.getElementById('detailFaktur').textContent = data.penjualan.no_faktur;
            document.getElementById('detailKasir').textContent = data.penjualan.nama_kasir || 'Petugas';
            document.getElementById('detailItems').innerHTML = data.items.map(function (item) {
                const rupiah = new Intl.NumberFormat('id-ID');
                return '<tr>' +
                    '<td>' + escapeHtml(item.nama_produk || '-') + '</td>' +
                    '<td>' + escapeHtml(item.barcode || '-') + '</td>' +
                    '<td>' + escapeHtml(item.satuan || '-') + '</td>' +
                    '<td class="text-end">' + Number(item.qty) + '</td>' +
                    '<td class="text-end">Rp ' + rupiah.format(Number(item.harga_satuan)) + '</td>' +
                    '<td class="text-end">Rp ' + rupiah.format(Number(item.subtotal)) + '</td>' +
                    '</tr>';
            }).join('');
            document.getElementById('detailLoading').classList.add('d-none');
            document.getElementById('detailContent').classList.remove('d-none');
        } catch (error) {
            document.getElementById('detailLoading').textContent = error.message;
        }
    });
});

function escapeHtml(value) {
    const element = document.createElement('div');
    element.textContent = value;
    return element.innerHTML;
}
</script>
<?= $this->endSection() ?>
