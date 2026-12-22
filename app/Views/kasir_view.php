<!DOCTYPE html>
<html>
<head>
    <title>Kasir Penjual Bakso</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        .total { font-weight: bold; background: #e8f5e9; }
        .diskon { background: #fff3e0; color: #e65100; }
        .kembalian { background: #e3f2fd; }
        .kurang { background: #ffebee; color: #c62828; font-weight: bold; }
        a { color: #0066cc; text-decoration: none; }
        a:hover { text-decoration: underline; }
        form { margin-bottom: 20px; }
        input[type="text"] { width: 200px; }
    </style>
</head>
<body>

    <h2>Aplikasi Kasir Penjual Bakso</h2>

    <!-- FORM TAMBAH PESANAN -->
    <form action="<?= base_url('kasir/simpan') ?>" method="post">
        <label>Pilih Menu:</label>
        <select name="nama_menu" required>
            <?php foreach ($daftar_harga as $nama => $harga) : ?>
                <option value="<?= esc($nama) ?>">
                    <?= esc($nama) ?> (Rp <?= number_format($harga, 0, ',', '.') ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label>Jumlah Porsi:</label>
        <input type="number" name="jumlah" value="1" min="1" required>

        <!-- ===== Tugas 3: Input Catatan ===== -->
        <label>Catatan:</label>
        <input type="text" name="catatan" placeholder="contoh: pedas, tanpa seledri">

        <button type="submit">Tambah ke Pesanan</button>
    </form>

    <hr>

    <!-- TABEL KERANJANG -->
    <h3>Daftar Pesanan</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Menu</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th>Catatan</th>  <!-- Tugas 3 -->
            <th>Aksi</th>
        </tr>

        <?php if (empty($pesanan)) : ?>
            <tr>
                <td colspan="7" style="text-align:center;">Belum ada pesanan</td>
            </tr>
        <?php else : ?>
            <?php foreach ($pesanan as $index => $item) : ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= esc($item['nama_menu']) ?></td>
                    <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                    <td><?= $item['jumlah'] ?></td>
                    <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                    <td><?= esc($item['catatan'] ?? '-') ?></td>  <!-- Tugas 3 -->
                    <td>
                        <a href="<?= base_url('kasir/edit/' . $index) ?>">Edit</a> |
                        <a href="<?= base_url('kasir/hapus/' . $index) ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>

        <tr class="total">
            <td colspan="4">TOTAL BELANJA</td>
            <td colspan="3">Rp <?= number_format($total_belanja, 0, ',', '.') ?></td>
        </tr>

        <!-- ===== Tugas 2: Tampilkan Diskon ===== -->
        <?php if ($diskon > 0) : ?>
            <tr class="diskon">
                <td colspan="4">DISKON 10%</td>
                <td colspan="3">- Rp <?= number_format($diskon, 0, ',', '.') ?></td>
            </tr>
            <tr class="total">
                <td colspan="4">TOTAL SETELAH DISKON</td>
                <td colspan="3">Rp <?= number_format($total_setelah_diskon, 0, ',', '.') ?></td>
            </tr>
        <?php endif; ?>
    </table>

    <br>

    <!-- FORM PEMBAYARAN -->
    <?php if (!empty($pesanan)) : ?>
        <h3>Perhitungan Pembayaran</h3>
        <form action="<?= base_url('kasir/bayar') ?>" method="post">
            Total yang harus dibayar: 
            <b>Rp <?= number_format($total_setelah_diskon, 0, ',', '.') ?></b>
            <br><br>
            Uang Pembeli: 
            <input type="number" name="uang_bayar" min="0" required>
            <button type="submit">Hitung Kembalian</button>
        </form>
    <?php endif; ?>

    <!-- HASIL PEMBAYARAN / VALIDASI -->
    <?php if (!empty($bayar)) : ?>
        <br>
        <?php if ($bayar['status'] === 'kurang') : ?>
            <!-- ===== Tugas 4: Pesan Uang Kurang ===== -->
            <div class="kurang" style="padding:15px; border:2px solid #c62828; border-radius:8px;">
                ⚠️ <?= esc($bayar['pesan']) ?><br>
                Uang Anda: Rp <?= number_format($bayar['uang_bayar'], 0, ',', '.') ?><br>
                Total Tagihan: Rp <?= number_format($bayar['total_setelah_diskon'], 0, ',', '.') ?>
            </div>
        <?php else : ?>
            <table class="kembalian">
                <tr>
                    <td>Total Tagihan</td>
                    <td>Rp <?= number_format($bayar['total_setelah_diskon'], 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td>Uang Pembeli</td>
                    <td>Rp <?= number_format($bayar['uang_bayar'], 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td><b>KEMBALIAN</b></td>
                    <td><b>Rp <?= number_format($bayar['kembalian'], 0, ',', '.') ?></b></td>
                </tr>
            </table>
        <?php endif; ?>
    <?php endif; ?>

    <br>
    <a href="<?= base_url('kasir/reset') ?>" onclick="return confirm('Reset semua pesanan?')">
        🔄 Reset Pesanan (Pelanggan Baru)
    </a>

</body>
</html>