<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="card card-custom p-4 col-md-6 mx-auto shadow-sm">
    <h4 class="fw-bold mb-3"><i class="bi bi-plus-circle"></i> Tambah Kategori Baru</h4>
    
    <!-- Form Pengiriman Data POST -->
    <form action="<?= base_url('kategori/simpan') ?>" method="post">
        
        <!-- Pengaman CSRF Token Bawaan CI4 -->
        <?= csrf_field() ?>
        
        <!-- Input Nama Kategori -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori</label>
            <input type="text" name="nama_kategori" 
                   class="form-control <?= session('errors.nama_kategori') ? 'is-invalid' : '' ?>" 
                   value="<?= old('nama_kategori') ?>" 
                   placeholder="Contoh: Alat Tulis Kantor" required autofocus>
            
            <!-- Pesan Feedback Error Validasi Nama Kategori -->
            <?php if (session('errors.nama_kategori')): ?>
                <div class="invalid-feedback"><?= session('errors.nama_kategori') ?></div>
            <?php endif; ?>
        </div>
        
        <!-- Input Keterangan (Tambahan Tugas Mandiri) -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Keterangan</label>
            <textarea class="form-control <?= session('errors.keterangan') ? 'is-invalid' : '' ?>" 
                      name="keterangan" rows="3" 
                      placeholder="Masukkan keterangan kategori (opsional)"><?= old('keterangan') ?></textarea>
            
            <!-- Pesan Feedback Error Validasi Keterangan -->
            <?php if (session('errors.keterangan')): ?>
                <div class="invalid-feedback"><?= session('errors.keterangan') ?></div>
            <?php endif; ?>
        </div>
        
        <div class="d-flex justify-content-end gap-2">
            <a href="<?= base_url('kategori') ?>" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Kategori</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>