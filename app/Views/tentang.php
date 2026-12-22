<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Tentang Aplikasi</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Informasi Sistem POS Minimarket</li>
    </ol>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-info-circle me-1"></i>
            Detail Aplikasi
        </div>
        <div class="card-body">
            <h5>Aplikasi POS Minimarket</h5>
            <p>Aplikasi ini dikembangkan untuk memudahkan pengelolaan transaksi, data master kategori, dan katalog produk secara efisien.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>