<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Catat Retur Barang</h4>
    <a href="<?= base_url('transaksi/retur') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<?php if (empty($daftar_supplier)) : ?>
    <div class="alert alert-warning">
        Belum ada data supplier. Retur ke supplier belum dapat dicatat sampai supplier ditambahkan.
    </div>
<?php endif ?>

<?php if (session('errors')) : ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session('errors') as $error) : ?>
                <li><?= esc($error) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif ?>

<div class="card">
    <div class="card-body">
        <form method="post" action="<?= base_url('transaksi/retur/simpan') ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">No. Retur</label>
                    <input type="text" name="no_retur" class="form-control" value="<?= esc(old('no_retur', $no_retur)) ?>" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Retur</label>
                    <input type="date" name="tanggal_retur" class="form-control" value="<?= esc(old('tanggal_retur', date('Y-m-d'))) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Retur</label>
                    <select id="jenisRetur" name="jenis_retur" class="form-select" required>
                        <option value="">Pilih jenis retur</option>
                        <option value="retur_supplier" <?= empty($daftar_supplier) ? 'disabled' : '' ?> <?= old('jenis_retur') === 'retur_supplier' ? 'selected' : '' ?>>Retur Pembelian (ke Supplier)</option>
                        <option value="retur_pelanggan" <?= old('jenis_retur') === 'retur_pelanggan' ? 'selected' : '' ?>>Retur Penjualan (dari Pelanggan)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Produk</label>
                    <select id="idProduk" name="id_produk" class="form-select" required>
                        <option value="">Pilih produk</option>
                        <?php foreach ($daftar_produk as $produk) : ?>
                            <option value="<?= (int) $produk['id_produk'] ?>"
                                    data-harga-beli="<?= esc($produk['harga_beli']) ?>"
                                    data-harga-jual="<?= esc($produk['harga_jual']) ?>"
                                    data-stok="<?= (int) $produk['stok'] ?>"
                                    data-satuan="<?= esc($produk['satuan']) ?>"
                                    <?= (string) old('id_produk') === (string) $produk['id_produk'] ? 'selected' : '' ?>>
                                <?= esc($produk['nama_produk']) ?> (Stok: <?= (int) $produk['stok'] ?>)
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-6 d-none" id="boxSupplier">
                    <label class="form-label">Supplier</label>
                    <select id="idSupplier" name="id_supplier" class="form-select">
                        <option value="">Pilih supplier</option>
                        <?php foreach ($daftar_supplier as $supplier) : ?>
                            <option value="<?= (int) $supplier['id_supplier'] ?>" <?= (string) old('id_supplier') === (string) $supplier['id_supplier'] ? 'selected' : '' ?>>
                                <?= esc($supplier['nama_supplier']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jumlah</label>
                    <input id="jumlah" type="number" name="jumlah" class="form-control" min="1" value="<?= esc(old('jumlah', 1)) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Harga Satuan</label>
                    <input id="hargaSatuan" type="text" class="form-control" value="0" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Total Nilai</label>
                    <input id="totalNilai" type="text" class="form-control" value="Rp 0" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Dampak Stok</label>
                    <input id="dampakStok" type="text" class="form-control" value="Pilih jenis dan produk" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nomor Faktur/Struk (opsional)</label>
                    <input type="text" name="no_faktur_ref" class="form-control" value="<?= esc(old('no_faktur_ref')) ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Alasan Retur</label>
                    <textarea name="alasan" class="form-control" minlength="5" required><?= esc(old('alasan')) ?></textarea>
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Retur</button>
                <a href="<?= base_url('transaksi/retur') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
const jenisRetur = document.getElementById('jenisRetur');
const idProduk = document.getElementById('idProduk');
const idSupplier = document.getElementById('idSupplier');
const boxSupplier = document.getElementById('boxSupplier');
const jumlah = document.getElementById('jumlah');
const hargaSatuan = document.getElementById('hargaSatuan');
const totalNilai = document.getElementById('totalNilai');
const dampakStok = document.getElementById('dampakStok');

function toggleSupplier() {
    if (jenisRetur.value === 'retur_supplier') {
        boxSupplier.classList.remove('d-none');
        idSupplier.setAttribute('required', 'required');
    } else {
        boxSupplier.classList.add('d-none');
        idSupplier.removeAttribute('required');
        idSupplier.value = '';
    }
    updateHargaDefault();
}

function updateHargaDefault() {
    const opt = idProduk.options[idProduk.selectedIndex];
    if (!opt || !opt.value) {
        hargaSatuan.value = 'Rp 0';
        hitungTotal();
        return;
    }
    const harga = jenisRetur.value === 'retur_supplier'
        ? Number(opt.dataset.hargaBeli || 0)
        : Number(opt.dataset.hargaJual || 0);
    hargaSatuan.value = 'Rp ' + harga.toLocaleString('id-ID');
    hitungTotal();
}

function hitungTotal() {
    const opt = idProduk.options[idProduk.selectedIndex];
    const qty = Math.max(0, Number(jumlah.value || 0));
    const harga = opt && opt.value
        ? Number(jenisRetur.value === 'retur_supplier'
            ? opt.dataset.hargaBeli || 0
            : opt.dataset.hargaJual || 0)
        : 0;
    totalNilai.value = 'Rp ' + (harga * qty).toLocaleString('id-ID');

    if (!opt || !opt.value || !jenisRetur.value) {
        dampakStok.value = 'Pilih jenis dan produk';
        return;
    }
    const stok = Number(opt.dataset.stok || 0);
    const satuan = opt.dataset.satuan || 'unit';
    dampakStok.value = jenisRetur.value === 'retur_supplier'
        ? `Stok berkurang ${qty} ${satuan} (tersedia ${stok})`
        : `Stok bertambah ${qty} ${satuan}`;
}

jenisRetur.addEventListener('change', toggleSupplier);
idProduk.addEventListener('change', updateHargaDefault);
jumlah.addEventListener('input', hitungTotal);
toggleSupplier();
</script>
<?= $this->endSection() ?>
