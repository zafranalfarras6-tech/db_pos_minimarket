<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Catat Stock Opname</h4>
    <a href="<?= base_url('transaksi/stock-opname') ?>" class="btn btn-secondary">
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

<div class="card">
    <div class="card-body">
        <form method="post" action="<?= base_url('transaksi/stock-opname/simpan') ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="no_opname" class="form-label">No. Opname</label>
                    <input id="no_opname" type="text" name="no_opname" class="form-control" value="<?= esc(old('no_opname', $no_opname_auto)) ?>" readonly required>
                </div>
                <div class="col-md-4">
                    <label for="tanggal_opname" class="form-label">Tanggal Opname</label>
                    <input id="tanggal_opname" type="date" name="tanggal_opname" class="form-control" value="<?= esc(old('tanggal_opname', date('Y-m-d'))) ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="produkCari" class="form-label">Cari / Scan Barcode Produk</label>
                    <input id="produkCari" type="search" class="form-control" placeholder="Ketik nama atau scan barcode" autocomplete="off">
                </div>
                <div class="col-md-6">
                    <label for="idProduk" class="form-label">Produk</label>
                    <select id="idProduk" name="id_produk" class="form-select" required>
                        <option value="">Pilih produk</option>
                        <?php foreach ($daftar_produk as $produk) : ?>
                            <option value="<?= (int) $produk['id_produk'] ?>"
                                data-nama="<?= esc($produk['nama_produk'], 'attr') ?>"
                                data-barcode="<?= esc($produk['barcode'] ?? '', 'attr') ?>"
                                data-stok="<?= (int) $produk['stok'] ?>"
                                data-harga-beli="<?= esc($produk['harga_beli'], 'attr') ?>"
                                data-satuan="<?= esc($produk['satuan'], 'attr') ?>"
                                data-expired="<?= esc($produk['tgl_expired'] ?? '', 'attr') ?>"
                                <?= (string) old('id_produk') === (string) $produk['id_produk'] ? 'selected' : '' ?>>
                                <?= esc($produk['nama_produk']) ?> (Stok: <?= (int) $produk['stok'] ?>, Barcode: <?= esc($produk['barcode'] ?? '-') ?>)
                            </option>
                        <?php endforeach ?>
                    </select>
                    <small class="text-muted" id="expiredSaatIni"></small>
                </div>
                <div class="col-md-3">
                    <label for="stokFisik" class="form-label">Stok Fisik</label>
                    <input id="stokFisik" type="number" name="stok_fisik" class="form-control" min="0" step="1" value="<?= esc(old('stok_fisik', '')) ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="hargaBeli" class="form-label">Harga Beli (HPP)</label>
                    <input id="hargaBeli" type="text" class="form-control" value="Rp 0" readonly>
                </div>
                <div class="col-md-6">
                    <label for="tgl_expired_baru" class="form-label">Tanggal Expired Batch (opsional)</label>
                    <input id="tgl_expired_baru" type="date" name="tgl_expired_baru" class="form-control" value="<?= esc(old('tgl_expired_baru', '')) ?>">
                    <small class="text-muted">Isi hanya jika tanggal expired pada master produk perlu diperbarui.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Hasil Perhitungan</label>
                    <div id="previewSelisih" class="alert alert-secondary mb-0" role="status" aria-live="polite">
                        Pilih produk dan masukkan jumlah stok fisik.
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label d-block">Preset Alasan</label>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <?php foreach (['Cocok', 'Rusak/Bocor', 'Expired Dimusnahkan', 'Hilang/Selisih', 'Update Batch Expired'] as $preset) : ?>
                            <button type="button" class="btn btn-sm btn-outline-secondary preset-alasan" data-alasan="<?= esc($preset, 'attr') ?>"><?= esc($preset) ?></button>
                        <?php endforeach ?>
                    </div>
                    <label for="alasan" class="form-label">Alasan / Catatan Audit</label>
                    <textarea id="alasan" name="alasan" class="form-control" maxlength="255" minlength="3" rows="3" required><?= esc(old('alasan', '')) ?></textarea>
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Simpan Stock Opname
                </button>
                <a href="<?= base_url('transaksi/stock-opname') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
const produkCari = document.getElementById('produkCari');
const idProduk = document.getElementById('idProduk');
const stokFisik = document.getElementById('stokFisik');
const hargaBeli = document.getElementById('hargaBeli');
const previewSelisih = document.getElementById('previewSelisih');
const expiredSaatIni = document.getElementById('expiredSaatIni');
const expiredBaru = document.getElementById('tgl_expired_baru');

function produkTerpilih() {
    return idProduk.options[idProduk.selectedIndex];
}

function updatePreview() {
    const option = produkTerpilih();
    if (!option || !option.value) {
        hargaBeli.value = 'Rp 0';
        expiredSaatIni.textContent = '';
        previewSelisih.className = 'alert alert-secondary mb-0';
        previewSelisih.textContent = 'Pilih produk dan masukkan jumlah stok fisik.';
        return;
    }

    const sistem = Number(option.dataset.stok || 0);
    const fisikValue = stokFisik.value;
    const hpp = Number(option.dataset.hargaBeli || 0);
    const expired = option.dataset.expired || '';
    hargaBeli.value = 'Rp ' + hpp.toLocaleString('id-ID');
    expiredSaatIni.textContent = 'Tanggal expired saat ini: ' + (expired || 'belum diisi');
    if (!expiredBaru.value && expired) {
        expiredBaru.value = expired;
    }

    if (fisikValue === '') {
        previewSelisih.className = 'alert alert-secondary mb-0';
        previewSelisih.textContent = 'Stok sistem: ' + sistem + ' ' + (option.dataset.satuan || '') + '. Masukkan stok fisik.';
        return;
    }

    const fisik = Number(fisikValue);
    const selisih = fisik - sistem;
    const nilai = selisih * hpp;
    let jenis = 'Cocok';
    let alertClass = 'alert-success';
    if (selisih < 0) {
        jenis = 'Stok kurang';
        alertClass = 'alert-danger';
    } else if (selisih > 0) {
        jenis = 'Stok lebih';
        alertClass = 'alert-primary';
    }

    previewSelisih.className = 'alert ' + alertClass + ' mb-0';
    previewSelisih.textContent = jenis + ': selisih ' + (selisih > 0 ? '+' : '') +
        selisih + ' ' + (option.dataset.satuan || '') +
        ' (nilai HPP Rp ' + nilai.toLocaleString('id-ID') + ').';
}

produkCari.addEventListener('input', function () {
    const term = this.value.trim().toLocaleLowerCase();
    let exactBarcodeMatch = '';

    Array.from(idProduk.options).forEach(function (option, index) {
        if (index === 0) {
            option.hidden = false;
            return;
        }
        const nama = (option.dataset.nama || '').toLocaleLowerCase();
        const barcode = (option.dataset.barcode || '').toLocaleLowerCase();
        option.hidden = term !== '' && !nama.includes(term) && !barcode.includes(term);
        if (term !== '' && barcode === term) {
            exactBarcodeMatch = option.value;
        }
    });

    if (exactBarcodeMatch) {
        idProduk.value = exactBarcodeMatch;
        const match = produkTerpilih();
        stokFisik.value = match.dataset.stok || '0';
        produkCari.value = match.dataset.nama || '';
        Array.from(idProduk.options).forEach(function (option) {
            option.hidden = false;
        });
    }
    updatePreview();
});

idProduk.addEventListener('change', function () {
    const option = produkTerpilih();
    if (option && option.value) {
        produkCari.value = option.dataset.nama || '';
        expiredBaru.value = option.dataset.expired || '';
    }
    updatePreview();
});

stokFisik.addEventListener('input', updatePreview);
document.querySelectorAll('.preset-alasan').forEach(function (button) {
    button.addEventListener('click', function () {
        document.getElementById('alasan').value = this.dataset.alasan;
    });
});

updatePreview();
</script>
<?= $this->endSection() ?>
