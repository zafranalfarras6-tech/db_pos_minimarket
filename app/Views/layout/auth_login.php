<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login' ?> - Smart POS Minimarket</title>
    <!-- Bootstrap CSS, Icons, & Tema CSS Lokal Offline -->
    <link href="<?= base_url('bootstrap-5.3.3-dist/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('bootstrap-icons-1.11.3/font/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/pos-theme.css') ?>">
</head> 
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

    <!-- Tempat Injeksi Konten Login (Full Layar / Ditengah) -->
    <div class="container">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="<?= base_url('bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>