<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Cetak Laporan Penjualan') ?></title>
    <style>
        body { font-family: Arial, sans-serif; color: #111; margin: 24px; }
        .header { text-align: center; border-bottom: 2px solid #333; margin-bottom: 16px; padding-bottom: 12px; }
        .summary { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        .summary div { border: 1px solid #bbb; padding: 8px 12px; min-width: 150px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #777; padding: 6px; }
        th { background: #eee; }
        .text-end { text-align: right; }
        .actions { margin-bottom: 16px; }
        @media print {
            @page { size: landscape; margin: 10mm; }
            body { margin: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="actions no-print">
    <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    <button type="button" onclick="window.close()">Tutup</button>
</div>
<header class="header">
    <h2><?= esc($toko['nama_toko'] ?? 'POS MINIMARKET MODERN') ?></h2>
    <?php if (! empty($toko['tagline'])) : ?>
        <p style="margin: 0 0 4px; color: #555;"><?= esc($toko['tagline']) ?></p>
    <?php endif ?>
    <p style="margin: 0 0 8px; color: #555; font-size: 13px;">
        <?= esc($toko['alamat'] ?? '') ?> &bull; Telp: <?= esc($toko['telepon'] ?? '') ?>
    </p>
    <h3>Laporan Penjualan &amp; Kinerja Keuangan</h3>
    <div>Periode: <?= date('d/m/Y', strtotime($tgl_awal)) ?> s/d <?= date('d/m/Y', strtotime($tgl_akhir)) ?></div>
</header>
<section class="summary">
    <div><strong>Total Transaksi</strong><br><?= number_format((int) $ringkasan['total_transaksi'], 0, ',', '.') ?></div>
    <div><strong>Pendapatan Bersih</strong><br>Rp <?= number_format((float) $ringkasan['pendapatan_bersih'], 0, ',', '.') ?></div>
    <div><strong>Modal / HPP</strong><br>Rp <?= number_format((float) $ringkasan['total_modal'], 0, ',', '.') ?></div>
    <div><strong>Laba Kotor</strong><br>Rp <?= number_format((float) $ringkasan['laba_kotor'], 0, ',', '.') ?></div>
</section>
<table>
    <thead>
        <tr>
            <th>No.</th><th>No. Faktur</th><th>Tanggal</th><th>Kasir</th>
            <th class="text-end">Omzet</th><th class="text-end">Diskon</th>
            <th class="text-end">Pendapatan Bersih</th><th class="text-end">Modal/HPP</th>
            <th class="text-end">Laba Kotor</th>
        </tr>
    </thead>
    <tbody>
    <?php if (! empty($laporan)) : ?>
        <?php $no = 1 ?>
        <?php foreach ($laporan as $row) : ?>
            <?php $modal = (float) ($row['total_modal'] ?? 0); $laba = (float) $row['total_bersih'] - $modal ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($row['no_faktur']) ?></td>
                <td><?= esc(date('d/m/Y H:i', strtotime($row['tanggal']))) ?></td>
                <td><?= esc($row['nama_kasir'] ?? 'Petugas') ?></td>
                <td class="text-end">Rp <?= number_format((float) $row['total_kotor'], 0, ',', '.') ?></td>
                <td class="text-end">Rp <?= number_format((float) $row['diskon'], 0, ',', '.') ?></td>
                <td class="text-end">Rp <?= number_format((float) $row['total_bersih'], 0, ',', '.') ?></td>
                <td class="text-end">Rp <?= number_format($modal, 0, ',', '.') ?></td>
                <td class="text-end">Rp <?= number_format($laba, 0, ',', '.') ?></td>
            </tr>
        <?php endforeach ?>
    <?php else : ?>
        <tr><td colspan="9" style="text-align:center">Tidak ada transaksi pada periode tersebut.</td></tr>
    <?php endif ?>
    </tbody>
</table>
</body>
</html>
