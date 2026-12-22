<!DOCTYPE html>
<html>
<head>
    <title>Profil Kafe</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .box {
            border: 2px solid #333;
            padding: 20px;
            border-radius: 10px;
            max-width: 450px;
            background-color: #f8f9fa;
        }
        h2 {
            margin-top: 0;
            color: #0066cc;
        }
    </style>
</head>
<body>

    <div class="box">
        <h2>Profil Kafe</h2>
        <p><strong>Nama Kafe:</strong> <?= esc($nama_kafe) ?></p>
        <p><strong>Alamat:</strong> <?= esc($alamat) ?></p>
        <p><strong>No. Telepon:</strong> <?= esc($no_telepon) ?></p>
        <br>
        <a href="<?= base_url('kasir') ?>">← Kembali ke Menu Kasir</a>
    </div>

</body>
</html>