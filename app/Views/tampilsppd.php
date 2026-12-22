<!-- File: app/Views/tampilsppd.php -->
<center>
<h2>Tampil Data SPPD</h2>
<hr>
<table border="1" cellpadding="8" cellspacing="0">
<tr>
<th>Kode Keberangkatan</th>
<th>Agenda</th>
<th>Biaya Transportasi</th>
<th>Biaya Penginapan</th>
<th>Biaya Pokok</th>
<th>Total</th>
<th>Aksi</th>
</tr>
<?php foreach ($sppdok as $data): ?>
<tr>
<td><?= $data['kode'] ?></td>
<td><?= $data['agenda'] ?></td>
<td><?= $data['btransportasi'] ?></td>
<td><?= $data['bpenginapan'] ?></td>
<td><?= $data['bpokok'] ?></td>
<td><?= $data['total'] ?></td>
<td><a href="<?= base_url('sppd/hapus/' .
 $data['id']) ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a></td>
</tr>
<?php endforeach; ?>
</table>
</center>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
        margin: 40px;
    }
    h2 {
        color: #333;
    }
    table {
        background-color: #ffffff;
        border-collapse: collapse;
        box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
    }
    th {
        background-color: #007bff;
        color: white;
        padding: 12px;
    }
    td {
        padding: 10px 15px;
        border-bottom: 1px solid #dee2e6;
    }
    input, select {
        padding: 8px;
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
    button {
        background-color: #28a745;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 4px;
        cursor: pointer;
    }
    button:hover {
        background-color: #218838;
    }
</style>