<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk <?= esc($penjualan['no_faktur']) ?></title>
    <style>
        body {
            color: #111;
            font: 12px/1.4 "Courier New", monospace;
            margin: 16px auto;
            --receipt-width: 72mm;
            width: var(--receipt-width);
            max-width: calc(100vw - 20px);
            padding: 0 4mm;
        }
        .receipt { width: 100%; }
        .center { text-align: center; }
        .right { text-align: right; }
        .row { display: flex; justify-content: space-between; gap: 8px; }
        .item { margin: 8px 0; }
        .rule { border-top: 1px dashed #111; margin: 8px 0; }
        table { border-collapse: collapse; width: 100%; }
        td { vertical-align: top; }
        .actions { display: flex; gap: 8px; justify-content: center; margin: 16px auto; }
        button, a { font: 14px Arial, sans-serif; padding: 8px 12px; }
        @media print {
            @page { size: auto; margin: 3mm; }
            body { margin: 0 auto; max-width: 100%; padding: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
<main class="receipt">
    <header class="center">
        <strong><?= esc($toko['nama_toko'] ?? 'SMART POS MINIMARKET') ?></strong><br>
        <?php if (! empty($toko['tagline'])) : ?>
            <span><?= esc($toko['tagline']) ?></span><br>
        <?php endif ?>
        <?php if (! empty($toko['alamat'])) : ?>
            <span><?= esc($toko['alamat']) ?></span><br>
        <?php endif ?>
        <span>Telp: <?= esc($toko['telepon'] ?? '') ?> &bull; POS System</span>
        <div class="rule"></div>
        <span>Faktur: <?= esc($penjualan['no_faktur']) ?></span><br>
        <span><?= esc(date('d/m/Y H:i', strtotime($penjualan['tanggal']))) ?></span><br>
        <span>Kasir: <?= esc($penjualan['nama_kasir'] ?? 'Petugas') ?></span>
    </header>

    <div class="rule"></div>
    <table>
        <tbody>
        <?php foreach ($items as $item) : ?>
            <tr><td colspan="2"><?= esc($item['nama_produk']) ?></td></tr>
            <tr class="item">
                <td><?= (int) $item['qty'] ?> x <?= number_format((float) $item['harga_satuan'], 0, ',', '.') ?></td>
                <td class="right"><?= number_format((float) $item['subtotal'], 0, ',', '.') ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>

    <div class="rule"></div>
    <div class="row"><span>Total Kotor</span><span>Rp <?= number_format((float) $penjualan['total_kotor'], 0, ',', '.') ?></span></div>
    <div class="row"><span>Diskon</span><span>- Rp <?= number_format((float) $penjualan['diskon'], 0, ',', '.') ?></span></div>
    <div class="row"><strong>Total Bersih</strong><strong>Rp <?= number_format((float) $penjualan['total_bersih'], 0, ',', '.') ?></strong></div>
    <div class="row"><span>Tunai</span><span>Rp <?= number_format((float) $penjualan['uang_bayar'], 0, ',', '.') ?></span></div>
    <div class="row"><span>Kembalian</span><span>Rp <?= number_format((float) $penjualan['uang_kembali'], 0, ',', '.') ?></span></div>
    <div class="rule"></div>
    <footer class="center">
        <strong><?= esc($toko['footer_struk'] ?? 'TERIMA KASIH ATAS KUNJUNGAN ANDA') ?></strong><br>
        <span>-- Layanan Konsumen: <?= esc($toko['email'] ?? 'pos@jayanusa.ac.id') ?> --</span>
    </footer>
</main>

<div class="actions">
    <label for="paperWidth">Ukuran:</label>
    <select id="paperWidth">
        <option value="72mm">80 mm</option>
        <option value="52mm">58 mm</option>
    </select>
    <button type="button" onclick="window.print()">Cetak Struk</button>
    <a href="<?= base_url('kasir') ?>">Kembali ke Kasir</a>
</div>
<script>
document.getElementById('paperWidth').addEventListener('change', function () {
    document.body.style.setProperty('--receipt-width', this.value);
});
</script>
</body>
</html>
