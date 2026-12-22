<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-1">Kasir Point of Sale</h4>
        <span class="text-muted">Petugas: <?= esc($kasir_nama) ?> · Faktur berikutnya: <?= esc($no_faktur) ?></span>
    </div>
    <a href="<?= base_url('kasir/riwayat') ?>" class="btn btn-outline-primary">
        <i class="bi bi-clock-history"></i> Riwayat Penjualan
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Tambah Produk</div>
            <div class="card-body">
                <form method="post" action="<?= base_url('kasir/tambah-item') ?>" class="row g-2 align-items-end">
                    <?= csrf_field() ?>
                    <div class="col-md-5">
                        <label for="barcodeInput" class="form-label">Scan Barcode</label>
                        <input type="text" name="barcode" id="barcodeInput" class="form-control form-control-lg"
                            placeholder="Scan barcode lalu tekan Enter" autofocus autocomplete="off">
                    </div>
                    <div class="col-md-5">
                        <label for="idProduk" class="form-label">Atau pilih produk</label>
                        <select name="id_produk" id="idProduk" class="form-select form-select-lg">
                            <option value="">Pilih produk</option>
                            <?php foreach ($daftar_produk as $produk) : ?>
                                <option value="<?= (int) $produk['id_produk'] ?>">
                                    <?= esc($produk['nama_produk']) ?> — Stok <?= (int) $produk['stok'] ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-plus-lg"></i> Tambah
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Keranjang Belanja</strong>
                <?php if (! empty($cart)) : ?>
                    <form method="post" action="<?= base_url('kasir/reset') ?>" onsubmit="return confirm('Kosongkan seluruh keranjang?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i> Kosongkan
                        </button>
                    </form>
                <?php endif ?>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (! empty($cart)) : ?>
                        <?php foreach ($cart as $idProduk => $item) : ?>
                            <tr>
                                <td>
                                    <strong><?= esc($item['nama_produk']) ?></strong>
                                    <br><small class="text-muted"><?= esc($item['barcode'] ?? '') ?></small>
                                </td>
                                <td class="text-end">Rp <?= number_format((float) $item['harga_satuan'], 0, ',', '.') ?></td>
                                <td class="text-center text-nowrap">
                                    <form method="post" action="<?= base_url('kasir/update-item/' . (int) $idProduk) ?>" class="d-inline-flex align-items-center gap-1">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="qty" value="<?= max(1, (int) $item['qty'] - 1) ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" aria-label="Kurangi jumlah">−</button>
                                    </form>
                                    <span class="px-1"><?= (int) $item['qty'] ?> <?= esc($item['satuan'] ?? '') ?></span>
                                    <form method="post" action="<?= base_url('kasir/update-item/' . (int) $idProduk) ?>" class="d-inline-flex align-items-center gap-1">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="qty" value="<?= (int) $item['qty'] + 1 ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" aria-label="Tambah jumlah">+</button>
                                    </form>
                                </td>
                                <td class="text-end">Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <form method="post" action="<?= base_url('kasir/hapus-item/' . (int) $idProduk) ?>" onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus produk">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-basket2 fs-2 d-block mb-2"></i>
                                Keranjang masih kosong. Scan barcode atau pilih produk.
                            </td>
                        </tr>
                    <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card bg-dark text-white mb-3 shadow-sm">
            <div class="card-body text-end">
                <span class="small text-light">TOTAL KOTOR</span>
                <div class="display-6 text-warning fw-bold">Rp <?= number_format($total_kotor, 0, ',', '.') ?></div>
                <input type="hidden" id="totalKotorInput" value="<?= esc((string) $total_kotor, 'attr') ?>">
            </div>
        </div>

        <form method="post" action="<?= base_url('kasir/bayar') ?>" class="card shadow-sm" id="formPembayaran">
            <?= csrf_field() ?>
            <div class="card-header bg-white fw-bold">Pembayaran Tunai</div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="diskonInput" class="form-label fw-bold">Diskon (Rp)</label>
                    <input type="number" name="diskon" id="diskonInput" class="form-control" value="0" min="0"
                        max="<?= max(0, (int) floor($total_kotor)) ?>" step="1">
                </div>
                <div class="mb-3">
                    <label for="uangBayarInput" class="form-label fw-bold">Uang Tunai (Rp)</label>
                    <input type="text" name="uang_bayar" id="uangBayarInput" class="form-control form-control-lg"
                        inputmode="numeric" placeholder="0" autocomplete="off" required>
                </div>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    <button type="button" class="btn btn-sm btn-outline-secondary quick-cash" data-kind="exact">Uang Pas</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary quick-cash" data-extra="20000">+20rb</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary quick-cash" data-extra="50000">+50rb</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary quick-cash" data-extra="100000">+100rb</button>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Total Bersih</span>
                    <strong id="totalBersih">Rp 0</strong>
                </div>
                <div class="p-3 rounded mb-3 border" id="kotakKembalian" style="background-color:#fef2f2">
                    <span class="small text-muted d-block">UANG KEMBALIAN</span>
                    <span id="textKembalian" class="fs-4 fw-bold text-danger">Rp 0</span>
                </div>
                <button type="submit" class="btn btn-success btn-lg w-100" <?= empty($cart) ? 'disabled' : '' ?>>
                    <i class="bi bi-cash-coin"></i> Bayar &amp; Cetak Struk
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const totalKotor = Number(document.getElementById('totalKotorInput').value) || 0;
const diskonInput = document.getElementById('diskonInput');
const uangBayarInput = document.getElementById('uangBayarInput');
const totalBersihOutput = document.getElementById('totalBersih');
const textKembalian = document.getElementById('textKembalian');
const kotakKembalian = document.getElementById('kotakKembalian');

function uangAngka(value) {
    return Number(String(value).replace(/\D/g, '')) || 0;
}

function formatRupiah(value) {
    return Math.round(value).toLocaleString('id-ID');
}

function nilaiDiskon() {
    return Math.min(Math.floor(totalKotor), Math.max(0, Math.trunc(Number(diskonInput.value) || 0)));
}

function hitungTotalDanKembalian() {
    const diskon = nilaiDiskon();
    const totalBersih = Math.max(0, totalKotor - diskon);
    const uangBayar = uangAngka(uangBayarInput.value);
    const kembalian = uangBayar - totalBersih;
    totalBersihOutput.textContent = 'Rp ' + formatRupiah(totalBersih);

    if (kembalian < 0) {
        textKembalian.textContent = '-Rp ' + formatRupiah(Math.abs(kembalian));
        textKembalian.className = 'fs-4 fw-bold text-danger';
        kotakKembalian.style.backgroundColor = '#fef2f2';
    } else {
        textKembalian.textContent = 'Rp ' + formatRupiah(kembalian);
        textKembalian.className = 'fs-4 fw-bold text-success';
        kotakKembalian.style.backgroundColor = '#f0fdf4';
    }
}

diskonInput.addEventListener('input', function () {
    const discount = Number(this.value) || 0;
    if (discount > totalKotor) {
        this.value = String(Math.floor(totalKotor));
    }
    hitungTotalDanKembalian();
});
uangBayarInput.addEventListener('input', hitungTotalDanKembalian);
document.querySelectorAll('.quick-cash').forEach(function (button) {
    button.addEventListener('click', function () {
        const net = Math.max(0, totalKotor - nilaiDiskon());
        const amount = this.dataset.kind === 'exact'
            ? net
            : net + Number(this.dataset.extra || 0);
        uangBayarInput.value = String(Math.ceil(amount));
        hitungTotalDanKembalian();
        uangBayarInput.focus();
    });
});

hitungTotalDanKembalian();
</script>
<?= $this->endSection() ?>
