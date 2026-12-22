<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Riwayat Transaksi Penjualan</h4>
    <a href="<?= base_url('kasir') ?>" class="btn btn-primary">
        <i class="bi bi-cart"></i> Kembali ke Kasir
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-success h-100"><div class="card-body">
            <span class="text-muted small">Total Akumulasi Omzet</span>
            <h4 class="text-success fw-bold mb-0">Rp <?= number_format((float) $total_omzet, 0, ',', '.') ?></h4>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card border-primary h-100"><div class="card-body">
            <span class="text-muted small">Jumlah Transaksi Terbit</span>
            <h4 class="fw-bold mb-0"><?= number_format((int) $total_transaksi, 0, ',', '.') ?> Struk</h4>
        </div></div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Arsip Faktur</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>No. Faktur</th>
                    <th>Tanggal &amp; Waktu</th>
                    <th class="text-end">Total Bersih</th>
                    <th>Kasir</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (! empty($riwayat)) : ?>
                <?php $no = 1 ?>
                <?php foreach ($riwayat as $transaksi) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= esc($transaksi['no_faktur']) ?></strong></td>
                        <td><?= esc($transaksi['tanggal']) ?></td>
                        <td class="text-end">Rp <?= number_format((float) $transaksi['total_bersih'], 0, ',', '.') ?></td>
                        <td><?= esc($transaksi['nama_kasir'] ?? 'Petugas') ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('kasir/struk/' . (int) $transaksi['Id_penjualan']) ?>"
                                target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-printer"></i> Cetak Ulang
                            </a>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else : ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat transaksi.</td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
    <?php if (isset($pager)) : ?>
        <div class="card-footer"><?= $pager->links('penjualan', 'default_full') ?></div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
