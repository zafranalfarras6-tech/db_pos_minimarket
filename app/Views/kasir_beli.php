<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Berhasil</title>
</head>
<body style="font-family: Arial; padding: 20px;">

    <div style="border: 2px solid #00b081; padding: 15px; border-radius: 8px; max-width: 400px;">
        <h3 style="color: #00b081;">✓ Transaksi Berhasil!</h3>
        <p>Anda telah memesan menu: <strong><?= esc($barang) ?></strong></p>
        <p><em>Status: Pesanan sedang disiapkan di dapur.</em></p>
        <br>
        <a href="<?= base_url('kasir') ?>">← Kembali ke Menu Kasir</a>
    </div>

</body>
</html>