<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'POS' ?> Mini Market System</title>
    <!-- Bootstrap CSS, Icons, & Tema CSS Lokal Offline -->
    <link href="<?= base_url('bootstrap-5.3.3-dist/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('bootstrap-icons-1.11.3/font/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/pos-theme.css') ?>">
</head> 
<body>

    <!-- 1. PARSIAL NAVBAR ATAS (app/Views/layout/navbar.php) -->
    <?= $this->include('layout/navbar') ?>
    
    <div class="container-fluid">
        <div class="row">
            <!-- 2. PARSIAL SIDEBAR MENU (app/Views/layout/sidebar.php) -->
            <?= $this->include('layout/sidebar') ?>

            <!-- 3. TITIK INJEKSI KONTEN UTAMA & NOTIFIKASI -->
            <main class="col-md-9 col-lg-10 px-md-4 py-4">
                
                <!-- Notifikasi Flashdata Global (Sukses & Error) -->
                <div class="container-fluid px-0 mb-3">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                                <div><?= session()->getFlashdata('success') ?></div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                                <div><?= session()->getFlashdata('error') ?></div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Konten Utama Berjalan Dinamis -->
                <?= $this->renderSection('content') ?>

            </main>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="<?= base_url('bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>