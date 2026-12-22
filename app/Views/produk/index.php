<?= $this->extend('layout/template') ?> <!-- Sesuaikan dengan layout Anda jika ada -->
<?= $this->section('content') ?>

<form action="<?= base_url('produk') ?>" method="get" class="d-flex gap-2">
    <div class="input-group">
        <span class="input-group-text bg-light text-muted">
            <i class="bi bi-search"></i>
        </span>
        <input type="text"
               name="cari"
               class="form-control"
               placeholder="Cari nama produk, barcode, atau kategori..."
               value="<?= esc($cari) ?>">
        <button class="btn btn-primary px-3" type="submit">
            Cari
        </button>
        <?php if (!empty($cari)): ?>
        <a href="<?= base_url('produk') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-x-circle me-1"></i>Reset
        </a>
        <?php endif; ?>
    </div>
</form>
<div class="container mt-4">
    <h2>Daftar Produk</h2>
    <a href="<?= base_url('produk/tambah') ?>" class="btn btn-primary mb-3">Tambah Produk</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Barcode</th>
                <th>Nama Produk</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($produk as $item): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= esc($item['barcode']); ?></td>
                <td><?= esc($item['nama_produk']); ?></td>
                <td>Rp <?= number_format($item['harga_beli'], 0, ',', '.'); ?></td>
                <td>Rp <?= number_format($item['harga_jual'], 0, ',', '.'); ?></td>
                <td><?= esc($item['stok']); ?></td>
                <td><?= esc($item['satuan']); ?></td>
                <td>
                    <a href="<?= base_url('produk/edit/' . $item['id_produk']) ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                    <a href="<?= base_url('produk/hapus/' . $item['id_produk']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus produk?');">
    <i class="bi bi-trash"></i>
</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
 <div class="card-footer bg-white py-3 border-top">
    <div class="d-flex justify-content-between align-items-center">
        <div class="text-muted small">
                menampilkan <strong><?= $nomor_mulai ?></strong> sampai 
                <strong><?= min($nomor_mulai + count ($daftar_produk) - 1,
        $total_filtered) ?></strong>
            dari <strong><?= $total_filtered ?></strong> barang terdaftar
            <?php if(!empty($cari)) :?>
                (difilter dari total <? $total_semua ?> barang)
                <?php endif; ?>

        </div>
       <div>
        <?= $pager->links('produk','bootstrap_pagination') ?>
       </div>
    </div>
 </div>
<?= $this->endSection() ?>