<!-- File: app/Views/layout/navbar.php -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-pos bg-dark sticky-top py-2 px-3 shadow-sm">
    <div class="container-fluid">
        <!-- Logo & Nama Aplikasi Minimarket -->
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= base_url('/') ?>">
            <span class="badge bg-danger p-2"><i class="bi bi-cart4 fs-5"></i></span>
            <span class="text-white">FRAn<span class="text-warning">POS</span> MINIMARKET</span>
        </a>

        <!-- Info Operator, Role Dinamis & Tombol Logout -->
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-secondary px-3 py-2 d-none d-md-inline-flex align-items-center">
                <i class="bi bi-layers me-1"></i> 
            </span>

            <?php if (session()->get('isLoggedIn')): ?>
                <div class="text-light small text-end d-none d-sm-block">
                    <div>
                        <i class="bi bi-person-circle me-1 text-warning"></i>
                        <strong><?= esc(session()->get('nama_lengkap') ?? 'Operator') ?></strong>
                        <span class="badge bg-warning text-dark ms-1">
                            <?= strtoupper(esc(session()->get('role') ?? 'USER')) ?>
                        </span>
                    </div>
                    <span class="text-warning" style="font-size: 0.75rem;">
                        <i class="bi bi-mortarboard me-1"></i>
                    </span>
                </div>

                <!-- Tombol Logout Terkonfirmasi -->
                <a href="<?= base_url('logout') ?>"
                   class="btn btn-outline-danger btn-sm text-white"
                   onclick="return confirm('Apakah Anda yakin ingin keluar?');">
                    <i class="bi bi-box-arrow-right text-warning me-1"></i>Logout
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>