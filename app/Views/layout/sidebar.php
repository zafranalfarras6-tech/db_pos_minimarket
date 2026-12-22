<div class="col-md-3 col-lg-2 p-3 sidebar">
    <div class="py-3">

        <!-- 1. GRUP MENU UTAMA -->
        <div class="px-4 pb-2 mb-2 border-bottom">
            <small class="text-uppercase text-muted fw-bold">Menu Utama</small>
        </div>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <!-- Link Beranda: Aktif jika URL di / atau /home -->
                <a class="nav-link <?= (current_url() == base_url('/') || current_url() == base_url('home')) ? 'active' : '' ?>" href="<?= base_url('/') ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Beranda
                </a>
            </li>
        </ul>

        <!-- 2. CONTOH LINK MENU (Master Data) -->
        <div class="px-4 pb-2 mb-2 border-bottom">
            <small class="text-uppercase text-muted fw-bold">Master Data</small>
        </div>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <!-- Contoh Link Menu Master Kategori -->
                <a class="nav-link <?= url_is('kategori*') ? 'active' : '' ?>" href="<?= base_url('kategori') ?>">
                    <i class="bi bi-tags me-2"></i> Master Kategori
                </a>
            </li>
            <li class="nav-item">
                <!-- Contoh Link Menu Katalog Produk -->
                <a class="nav-link <?= url_is('produk*') ? 'active' : '' ?>" href="<?= base_url('produk') ?>">
                    <i class="bi bi-box-seam me-2"></i> Katalog Produk
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('supplier*') ? 'active' : '' ?>" href="<?= base_url('supplier') ?>">
                    <i class="bi bi-truck me-2"></i> Supplier
                </a>
            </li>

            <?php if (session('role') === 'admin') : ?>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('user*') ? 'active' : '' ?>" href="<?= base_url('user') ?>">
                        <i class="bi bi-people me-2"></i> User
                    </a>
                </li>
            <?php endif ?>

                    <div class="px-4 pb-2 mb-2 border-bottom">
            <small class="text-uppercase text-muted fw-bold">Transaksi</small>
        </div>

             <li class="nav-item">
                <!-- Contoh Link Menu Katalog Produk -->
                <a class="nav-link <?= url_is('kasir') ? 'active' : '' ?>" href="<?= base_url('kasir') ?>">
                    <i class="bi bi-cart me-2"></i> Kasir
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= url_is('kasir/riwayat') ? 'active' : '' ?>" href="<?= base_url('kasir/riwayat') ?>">
                    <i class="bi bi-clock-history me-2"></i> Riwayat Penjualan
                </a>
            </li>

            </li>
             <li class="nav-item">
                 <a class="nav-link <?= url_is('transaksi/retur*') ? 'active' : '' ?>" href="<?= base_url('transaksi/retur') ?>">
                     <i class="bi bi-arrow-left-right me-2"></i> Retur Barang
                 </a>
             </li>
             <li class="nav-item">
                 <a class="nav-link <?= url_is('transaksi/stock-opname*') ? 'active' : '' ?>" href="<?= base_url('transaksi/stock-opname') ?>">
                     <i class="bi bi-clipboard-check me-2 text-primary"></i> Stock Opname
                 </a>
             </li>
            <!-- Link 'Tentang Aplikasi' aktif jika URL berada di /tentang -->
            <li class="nav-item">
                <a class="nav-link <?= url_is('tentang') ? 'active' : '' ?>" href="<?= base_url('tentang') ?>">
                    <i class="bi bi-info-circle me-2"></i> Tentang
                </a>
            </li>

            <?php if (session('role') === 'admin') : ?>
                <div class="px-4 pb-2 mb-2 border-bottom">
                    <small class="text-uppercase text-muted fw-bold">Laporan</small>
                </div>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('laporan*') ? 'active' : '' ?>" href="<?= base_url('laporan/penjualan') ?>">
                        <i class="bi bi-bar-chart-line me-2"></i> Laporan Penjualan
                    </a>
                </li>

                <div class="px-4 pb-2 mb-2 border-bottom">
                    <small class="text-uppercase text-muted fw-bold">Sistem Dan Utilitas</small>
                </div>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('pengaturan*') ? 'active' : '' ?>" href="<?= base_url('pengaturan') ?>">
                        <i class="bi bi-sliders me-2 text-success"></i>
                        <span>Konfigurasi Toko</span>
                        <span class="badge bg-success-subtle text-success ms-auto">Ready</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('backup*') ? 'active' : '' ?>" href="<?= base_url('backup') ?>">
                        <i class="bi bi-shield-lock me-2 text-success"></i>
                        <span>Backup &amp; Security</span>
                        <span class="badge bg-success-subtle text-success ms-auto">Ready</span>
                    </a>
                </li>
            <?php endif ?>
        </ul>

    </div>
</div>
