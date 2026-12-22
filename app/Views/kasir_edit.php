<!DOCTYPE html>
<html>
<head>
    <title>Edit Pesanan</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; }
        td { padding: 8px; }
    </style>
</head>
<body>

    <h2>Edit Pesanan (Baris No. <?= $id + 1 ?>)</h2>

    <form action="<?= base_url('kasir/update/' . $id) ?>" method="post">
        <table>
            <tr>
                <td>Pilih Menu</td>
                <td>
                    <select name="nama_menu" required>
                        <?php foreach ($daftar_harga as $nama => $harga) : ?>
                            <option value="<?= esc($nama) ?>" <?= ($nama == $item['nama_menu']) ? 'selected' : '' ?>>
                                <?= esc($nama) ?> (Rp <?= number_format($harga, 0, ',', '.') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Jumlah Porsi</td>
                <td>
                    <input type="number" name="jumlah" value="<?= $item['jumlah'] ?>" min="1" required>
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit">Simpan Perubahan</button>
                    <a href="<?= base_url('kasir') ?>">Batal</a>
                </td>
            </tr>
        </table>
    </form>

</body>
</html>