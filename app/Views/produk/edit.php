<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<form action="<?= base_url('produk/update') ?>" method="post">
    <?= csrf_field() ?>
    <?php if (session()->has('errors')): ?>
    <div class="alert alert-danger" role="alert">
        <ul>
        <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
    <div class="mb-3">
        <label class="form-label">Barcode / EAN-13 *</label>
        <div class="input-group mb-2">
            <input type="text" id="barcode" name="barcode" class="form-control" placeholder="Scan / Ketik Barcode" value="<?= old('barcode') ?>" required>
            <button type="button" class="btn btn-outline-primary" id="btn_generate">Generate EAN-13</button>
        </div>
        <!-- Pratinjau Barcode SVG -->
        <div id="barcode_preview_box" style="display: none;" class="p-2 bg-light border rounded text-center">
            <svg id="barcode_svg"></svg>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori Barang *</label>
        <select name="id_kategori" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($daftar_kategori as $kat): ?>
            <option value="<?= $kat['id_kategori'] ?>" <?= (old('id_kategori') == $kat['id_kategori']) ? 'selected' : '' ?>>
                <?= esc($kat['nama_kategori']) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Produk Minimarket *</label>
        <input type="text" name="nama_produk" class="form-control" value="<?= old('nama_produk') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga Modal / Beli (Rp) *</label>
        <input type="number" id="harga_beli" name="harga_beli" class="form-control" value="<?= old('harga_beli') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga Jual / Eceran (Rp) *</label>
        <input type="number" id="harga_jual" name="harga_jual" class="form-control" value="<?= old('harga_jual') ?>" required>
        <!-- Penampil Margin Kalkulator Real-time -->
        <div class="form-text mt-1">Estimasi Margin: <span id="label_margin" class="fw-bold">Rp 0</span></div>
    </div>

    <div class="mb-3">
        <label class="form-label">Stok Awal Fisik *</label>
        <input type="number" name="stok" class="form-control" value="<?= old('stok', 10) ?>" min="0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Satuan Kemasan *</label>
        <input type="text" name="satuan" class="form-control" value="<?= old('satuan', 'Pcs') ?>" required>
    </div>

    <button type="submit" class="btn btn-success">Simpan ke Katalog</button>
    <a href="<?= base_url('produk/index') ?>" class="btn btn-secondary">Kembali</a>
</form>

<!-- JsBarcode Library (Offline) -->
<script src="<?= base_url('JsBarcode.all.min.js') ?>"></script>

<script>
    // 1. Script Interaktif Margin Kalkulator
    const hb = document.getElementById('harga_beli');
    const hj = document.getElementById('harga_jual');
    const lm = document.getElementById('label_margin');

    function hitungMargin() {
        const beli = parseFloat(hb.value) || 0;
        const jual = parseFloat(hj.value) || 0;
        const selisih = jual - beli;
        
        if (selisih < 0) {
            lm.className = 'fs-6 text-danger fw-bold';
            lm.textContent = 'Rugi Rp ' + Math.abs(selisih).toLocaleString('id-ID');
        } else {
            lm.className = 'fs-6 text-success fw-bold';
            lm.textContent = '+Rp ' + selisih.toLocaleString('id-ID');
        }
    }

    hb.addEventListener('input', hitungMargin);
    hj.addEventListener('input', hitungMargin);
    hitungMargin();

    // 2. Generator Barcode EAN-13 Resmi Indonesia (Prefix 899)
    const inputBarcode = document.getElementById('barcode');
    const btnGenerate = document.getElementById('btn_generate');
    const previewBox = document.getElementById('barcode_preview_box');

    function generateEAN13() {
        // Prefix 899 (GS1 Indonesia) + 9 digit acak = 12 digit dasar
        let code = "899";
        for (let i = 0; i < 9; i++) {
            code += Math.floor(Math.random() * 10);
        }
        // Hitung Digit Pemeriksa (Check Digit) standar EAN-13
        let sum = 0;
        for (let i = 0; i < 12; i++) {
            let d = parseInt(code[i], 10);
            sum += (i % 2 === 0) ? d : d * 3;
        }
        let checkDigit = (10 - (sum % 10)) % 10;
        return code + checkDigit;
    }

    function renderBarcodePreview(val) {
        if (!val || val.trim().length < 3) {
            if (previewBox) previewBox.style.display = 'none';
            return;
        }
        try {
            JsBarcode("#barcode_svg", val.trim(), {
                format: "CODE128", // Format Code128 fleksibel untuk angka & huruf
                width: 1.6,
                height: 45,
                displayValue: true,
                fontSize: 13,
                font: "monospace",
                margin: 5
            });
            if (previewBox) previewBox.style.display = 'block';
        } catch (e) {
            if (previewBox) previewBox.style.display = 'none';
        }
    }

    if (btnGenerate) {
        btnGenerate.addEventListener('click', function() {
            const barcodeBaru = generateEAN13();
            inputBarcode.value = barcodeBaru;
            renderBarcodePreview(barcodeBaru);
        });
    }

    if (inputBarcode) {
        inputBarcode.addEventListener('input', function() {
            renderBarcodePreview(this.value);
        });

        // Render awal jika ada nilai sebelumnya (old value)
        if (inputBarcode.value) {
            renderBarcodePreview(inputBarcode.value);
        }
    }
</script>

<?= $this->endSection() ?>