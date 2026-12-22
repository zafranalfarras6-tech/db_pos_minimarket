<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="card card-custom p-4 col-md-6 mx-auto shadow-sm">
    <h4 class="fw-bold mb-3"><i class="bi bi-pencil-square"></i> Edit Data Kategori</h4>
    
    <!-- Form Update Data POST dengan ID Kategori -->
    <form action="<?= base_url('kategori/update/' . $kategori['id_kategori']) ?>" method="post">
        
        <!-- Pengaman CSRF Token Bawaan CI4 -->
        <?= csrf_field() ?>
        
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori</label>
            <!-- Perbaikan dari titik (.) menjadi koma (,) -->
            <input type="text" name="nama_kategori" 
                   class="form-control <?= session('errors.nama_kategori') ? 'is-invalid' : '' ?>" 
                   value="<?= old('nama_kategori', $kategori['nama_kategori']) ?>" 
                   placeholder="Contoh: Alat Tulis Kantor" required autofocus>
            
            <!-- Pesan Feedback Error Validasi -->
            <?php if (session('errors.nama_kategori')): ?>
                <div class="invalid-feedback"><?= session('errors.nama_kategori') ?></div>
            <?php endif; ?>
        </div>

        <!-- Tambahan Kolom Keterangan (Tugas Mandiri) -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Keterangan</label>
            <textarea class="form-control <?= session('errors.keterangan') ? 'is-invalid' : '' ?>" 
                      name="keterangan" rows="3" 
                      placeholder="Masukkan keterangan kategori"><?= old('keterangan', $kategori['keterangan']) ?></textarea>
            
            <?php if (session('errors.keterangan')): ?>
                <div class="invalid-feedback"><?= session('errors.keterangan') ?></div>
            <?php endif; ?>
        </div>
        
        <div class="d-flex justify-content-end gap-2">
            <a href="<?= base_url('kategori') ?>" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-warning fw-semibold text-dark">Perbarui Data</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>