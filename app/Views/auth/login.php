<?= $this->extend('layout/auth_login') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="text-center mb-4 fw-bold">Login Sistem</h4>

                <!-- Notifikasi Flashdata Error (Jika password/username salah) -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Tampilan Error Validasi Form -->
                <?php if (session()->has('errors')): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach (session('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Form Login -->
                <form action="<?= base_url('login/proses') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                        <input type="text" name="username" class="form-control" value="<?= old('username') ?>" placeholder="Username" required>
                    </div>

                    <div class="input-group mb-4">
                        <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                        <!-- Diperbaiki: Atribut class ganda dihapus -->
                        <input type="password" name="password" id="password" class="form-control" placeholder="Kata Sandi" required>
                        <!-- Diperbaiki: id 'togglrPasswordBtn' diperbaiki jadi 'togglePasswordBtn' dan class 'input-group text' menjadi 'input-group-text' -->
                        <span class="input-group-text bg-light" id="togglePasswordBtn" style="cursor: pointer;">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Masuk ke Sistem</button>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- Script Tambahan untuk Tombol Lihat/Sembunyikan Password (Opsional) -->
<script>
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    if (togglePasswordBtn) {
        togglePasswordBtn.addEventListener('click', function () {
            // Ubah tipe input dari password ke text
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Ubah ikon mata
            toggleIcon.classList.toggle('bi-eye');
            toggleIcon.classList.toggle('bi-eye-slash');
        });
    }
</script>

<?= $this->endSection() ?>
