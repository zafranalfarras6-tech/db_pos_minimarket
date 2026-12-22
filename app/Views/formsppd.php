<!-- File: app/Views/formsppd.php -->
<form action="<?= base_url('sppd/simpan') ?>" name="form" method="post">
    <table>
        <tr>
            <td>Kode Keberangkatan</td>
            <td>
                <select name="kode" onchange="a()">
                    <option value="">Pilih</option>
                    <option value="k001">K001</option>
                    <option value="k002">K002</option>
                    <option value="k003">K003</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Agenda</td>
            <td><input type="text" name="agenda"></td>
        </tr>
        
    <td>Biaya Transportasi</td>
    <td><input type="number" name="transportasi" min="0" onkeyup="b()" required></td>
</tr>
<tr>
    <td>Biaya Penginapan</td>
    <td><input type="number" name="penginapan" min="0" onkeyup="b()" required></td>
</tr>
<tr>
    <td>Biaya Pokok</td>
    <td><input type="number" name="pokok" min="0" onkeyup="b()" required></td>
</tr>
            <td>Total</td>
            <td><input type="text" name="total" readonly></td>
        </tr>
        <!-- Ditambahkan: Tombol Tambah Data -->
        <tr>
            <td></td>
            <td><button type="submit">Tambah Data</button></td>
        </tr>
    </table>
</form>

<script>
    // Fungsi a(): Menentukan agenda otomatis berdasarkan kode yang dipilih
    function a() {
        var kode = document.form.kode.value;
        var agenda = document.form.agenda.value;

        if (kode == 'k001' || kode == 'K001') {
            document.form.agenda.value = "Rapat";
        } else if (kode == 'k002' || kode == 'K002') {
            document.form.agenda.value = "Dinas Luar";
        } else if (kode == 'k003' || kode == 'K003') {
            document.form.agenda.value = "Study";
        } else {
            document.form.agenda.value = "";
        }
    }

    // Fungsi b(): Menghitung total biaya otomatis
    function b() {
        var transportasi = document.form.transportasi.value;
        var penginapan = document.form.penginapan.value;
        var pokok = document.form.pokok.value;

        // parseInt digunakan untuk mengonversi string input menjadi angka
        // || 0 digunakan agar tidak menghasilkan nilai NaN jika input kosong
        document.form.total.value = parseInt(transportasi || 0) +
                                    parseInt(penginapan || 0) +
                                    parseInt(pokok || 0);
    }
</script>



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