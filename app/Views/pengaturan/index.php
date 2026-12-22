<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="mb-4">
    <h3 class="fw-bold mb-1"><i class="bi bi-sliders text-success me-2"></i>Konfigurasi Identitas Toko &amp; Struk</h3>
    <p class="text-muted mb-0">Terhubung langsung ke Struk Kasir &amp; Kop Laporan Penjualan.</p>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
<div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
    <?= session()->getFlashdata('pesan') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (session()->has('errors')): ?>
<div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
    <ul class="mb-0">
        <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
        <?php endforeach; ?>
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="row g-4">
    <!-- Form Profil & Identitas Toko -->
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-shop me-2"></i>Profil &amp; Identitas Minimarket</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('pengaturan/simpan') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="nama_toko">Nama Toko / Minimarket *</label>
                        <input type="text" name="nama_toko" id="nama_toko" class="form-control fw-bold"
                               value="<?= esc(old('nama_toko', $toko['nama_toko'] ?? '')) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="tagline">Tagline / Slogan Toko</label>
                        <input type="text" name="tagline" id="tagline" class="form-control"
                               value="<?= esc(old('tagline', $toko['tagline'] ?? '')) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="alamat">Alamat Lengkap *</label>
                        <textarea name="alamat" id="alamat" rows="2" class="form-control" required><?= esc(old('alamat', $toko['alamat'] ?? '')) ?></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="telepon">Telepon *</label>
                            <input type="text" name="telepon" id="telepon" class="form-control"
                                   value="<?= esc(old('telepon', $toko['telepon'] ?? '')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control"
                                   value="<?= esc(old('email', $toko['email'] ?? '')) ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" for="pemilik_pimpinan">Pimpinan / Pemilik</label>
                        <input type="text" name="pemilik_pimpinan" id="pemilik_pimpinan" class="form-control"
                               value="<?= esc(old('pemilik_pimpinan', $toko['pemilik_pimpinan'] ?? '')) ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="footer_struk">Footer Struk</label>
                        <textarea name="footer_struk" id="footer_struk" rows="3" class="form-control"><?= esc(old('footer_struk', $toko['footer_struk'] ?? '')) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-success px-4 fw-semibold">
                        <i class="bi bi-save me-2"></i>Simpan Konfigurasi Toko
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Live Preview Struk Kasir (Real-Time) -->
    <div class="col-lg-5">
        <div class="mb-2 fw-semibold"><i class="bi bi-receipt me-1"></i>Live Preview Struk Kasir (Real-Time)</div>
        <div class="bg-white p-3 shadow-sm rounded border mx-auto mx-lg-0" style="width: 310px; max-width: 100%; font-family: 'Courier New', monospace;">
            <div class="text-center pb-2 mb-2" style="border-bottom: 1px dashed #000;">
                <div class="fw-bold fs-6 text-uppercase" id="prev_nama"><?= esc($toko['nama_toko'] ?? '') ?></div>
                <div class="small text-muted" id="prev_tagline"><?= esc($toko['tagline'] ?? '') ?></div>
                <div class="small" id="prev_alamat" style="white-space: pre-line;"><?= esc($toko['alamat'] ?? '') ?></div>
                <div class="small">Telp: <span id="prev_telp"><?= esc($toko['telepon'] ?? '') ?></span></div>
            </div>

            <div class="small">
                <div>Faktur: INV-20261222-0001</div>
                <div class="d-flex justify-content-between mt-2">
                    <span>Aqua 600ml x2</span>
                    <span>Rp 8.000</span>
                </div>
                <div class="d-flex justify-content-between fw-bold mt-1">
                    <span>TOTAL AKHIR</span>
                    <span>Rp 8.000</span>
                </div>
            </div>

            <div class="text-center small pt-2 mt-2" style="border-top: 1px dashed #000;">
                <div id="prev_footer" style="white-space: pre-line;"><?= esc($toko['footer_struk'] ?? '') ?></div>
                <div class="text-muted mt-1">Email: <span id="prev_email"><?= esc($toko['email'] ?? '') ?></span></div>
            </div>
        </div>
    </div>
</div>

<script>
    const bindings = [
        ['nama_toko', 'prev_nama'],
        ['tagline', 'prev_tagline'],
        ['alamat', 'prev_alamat'],
        ['telepon', 'prev_telp'],
        ['email', 'prev_email'],
        ['footer_struk', 'prev_footer']
    ];

    bindings.forEach(([inputId, targetId]) => {
        const input = document.getElementById(inputId);
        const target = document.getElementById(targetId);
        if (!input || !target) return;

        input.addEventListener('input', function () {
            target.textContent = this.value;
        });
    });
</script>

<?= $this->endSection() ?>
