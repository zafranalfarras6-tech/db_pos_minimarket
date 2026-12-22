<?php

namespace App\Controllers;

use App\Models\PenjualanDetailModel;
use App\Models\PenjualanModel;
use App\Models\ProdukModel;

class Kasir extends BaseController
{
    protected $penjualanModel;
    protected $penjualanDetailModel;
    protected $produkModel;

    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
        $this->penjualanDetailModel = new PenjualanDetailModel();
        $this->produkModel = new ProdukModel();
    }

    public function index()
    {
        $cart = session()->get('cart') ?? [];
        if (! \is_array($cart)) {
            session()->remove('cart');
            return redirect()->to(base_url('kasir'))
                ->with('error', 'Data keranjang tidak valid. Silakan reset keranjang.');
        }

        $totalKotor = 0.0;
        foreach ($cart as $item) {
            $totalKotor += (float) ($item['harga_satuan'] ?? 0) * (int) ($item['qty'] ?? 0);
        }

        return view('kasir/index', [
            'title' => 'Kasir Transaksi Penjualan POS',
            'no_faktur' => $this->penjualanModel->generateNoFaktur(),
            'cart' => $cart,
            'total_kotor' => $totalKotor,
            'daftar_produk' => $this->produkModel
                ->where('stok >', 0)
                ->orderBy('nama_produk', 'ASC')
                ->findAll(),
            'kasir_nama' => session()->get('nama_lengkap') ?? 'Petugas Kasir',
        ]);
    }

    public function tambahItem()
    {
        $barcode = trim((string) $this->request->getPost('barcode'));
        $idProduk = (int) $this->request->getPost('id_produk');
        $qtyRaw = trim((string) $this->request->getPost('qty'));
        $qty = $qtyRaw === '' ? 1 : (ctype_digit($qtyRaw) ? (int) $qtyRaw : 0);

        if ($qty < 1) {
            return redirect()->to(base_url('kasir'))->with('error', 'Jumlah barang harus minimal 1.');
        }

        if ($barcode === '' && $idProduk < 1) {
            return redirect()->to(base_url('kasir'))->with('error', 'Scan barcode atau pilih produk terlebih dahulu.');
        }

        $produk = $barcode !== ''
            ? $this->produkModel->where('barcode', $barcode)->first()
            : $this->produkModel->find($idProduk);

        if (! $produk) {
            return redirect()->to(base_url('kasir'))->with('error', 'Produk tidak ditemukan.');
        }
        if ((int) $produk['stok'] < 1) {
            return redirect()->to(base_url('kasir'))->with('error', 'Stok produk habis.');
        }

        $cart = session()->get('cart') ?? [];
        if (! \is_array($cart)) {
            session()->remove('cart');
            return redirect()->to(base_url('kasir'))
                ->with('error', 'Data keranjang tidak valid. Silakan reset keranjang.');
        }

        $idProduk = (int) $produk['id_produk'];
        $qtyBaru = $qty + (int) ($cart[$idProduk]['qty'] ?? 0);
        if ($qtyBaru > (int) $produk['stok']) {
            return redirect()->to(base_url('kasir'))
                ->with('error', 'Jumlah di keranjang melebihi stok tersedia.');
        }

        $harga = (float) $produk['harga_jual'];
        $cart[$idProduk] = [
            'id_produk' => $idProduk,
            'nama_produk' => $produk['nama_produk'],
            'barcode' => $produk['barcode'],
            'satuan' => $produk['satuan'],
            'harga_satuan' => $harga,
            'qty' => $qtyBaru,
            'stok' => (int) $produk['stok'],
            'subtotal' => $harga * $qtyBaru,
        ];
        session()->set('cart', $cart);

        return redirect()->to(base_url('kasir'))->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function updateItem(int $idProduk)
    {
        $qtyRaw = trim((string) $this->request->getPost('qty'));
        $qty = ctype_digit($qtyRaw) ? (int) $qtyRaw : 0;
        $cart = session()->get('cart') ?? [];

        if (! \is_array($cart)) {
            session()->remove('cart');
            return redirect()->to(base_url('kasir'))
                ->with('error', 'Data keranjang tidak valid. Silakan mulai kembali.');
        }
        if (! isset($cart[$idProduk])) {
            return redirect()->to(base_url('kasir'))->with('error', 'Produk tidak ada di keranjang.');
        }
        if ($qty < 1) {
            return redirect()->to(base_url('kasir'))->with('error', 'Jumlah barang harus minimal 1.');
        }

        $produk = $this->produkModel->find($idProduk);
        if (! $produk) {
            return redirect()->to(base_url('kasir'))->with('error', 'Produk tidak ditemukan.');
        }
        if ($qty > (int) $produk['stok']) {
            return redirect()->to(base_url('kasir'))->with('error', 'Jumlah melebihi stok tersedia.');
        }

        $cart[$idProduk]['qty'] = $qty;
        $cart[$idProduk]['stok'] = (int) $produk['stok'];
        $cart[$idProduk]['subtotal'] = (float) $cart[$idProduk]['harga_satuan'] * $qty;
        session()->set('cart', $cart);

        return redirect()->to(base_url('kasir'))->with('success', 'Jumlah produk diperbarui.');
    }

    public function hapusItem(int $idProduk)
    {
        $cart = session()->get('cart') ?? [];
        if (! \is_array($cart)) {
            session()->remove('cart');
            return redirect()->to(base_url('kasir'))
                ->with('error', 'Data keranjang tidak valid. Silakan mulai kembali.');
        }
        if (! isset($cart[$idProduk])) {
            return redirect()->to(base_url('kasir'))->with('error', 'Produk tidak ada di keranjang.');
        }

        unset($cart[$idProduk]);
        session()->set('cart', $cart);

        return redirect()->to(base_url('kasir'))->with('success', 'Produk dihapus dari keranjang.');
    }

    public function resetCart()
    {
        session()->remove('cart');
        return redirect()->to(base_url('kasir'))->with('success', 'Keranjang berhasil dikosongkan.');
    }

    public function prosesBayar()
    {
        $cart = session()->get('cart') ?? [];
        if (! \is_array($cart)) {
            session()->remove('cart');
            return redirect()->to(base_url('kasir'))
                ->with('error', 'Data keranjang tidak valid. Silakan mulai kembali.');
        }
        if ($cart === []) {
            return redirect()->to(base_url('kasir'))->with('error', 'Keranjang masih kosong.');
        }

        $idUser = (int) session()->get('id_user');
        if ($idUser < 1) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Sesi kasir tidak valid. Silakan login kembali.');
        }

        $items = [];
        $totalKotor = 0.0;
        foreach ($cart as $idProduk => $item) {
            $idProduk = (int) $idProduk;
            $qty = (int) ($item['qty'] ?? 0);
            $harga = (float) ($item['harga_satuan'] ?? -1);
            if ($idProduk < 1 || $qty < 1 || $harga < 0) {
                return redirect()->to(base_url('kasir'))
                    ->with('error', 'Data keranjang tidak valid. Silakan reset keranjang.');
            }

            $subtotal = round($harga * $qty, 2);
            $items[$idProduk] = [
                'qty' => $qty,
                'harga_satuan' => $harga,
                'subtotal' => $subtotal,
            ];
            $totalKotor += $subtotal;
        }

        $diskonRaw = trim((string) $this->request->getPost('diskon'));
        $diskon = $diskonRaw === ''
            ? 0
            : (ctype_digit($diskonRaw) ? (int) $diskonRaw : null);
        $uangBayar = $this->parseRupiahAmount((string) $this->request->getPost('uang_bayar'));
        if ($diskon === null || $uangBayar === null) {
            return redirect()->to(base_url('kasir'))->with('error', 'Diskon dan uang tunai harus berupa angka yang valid.');
        }

        $totalBersih = max(0, $totalKotor - $diskon);
        if ($diskon > $totalKotor) {
            return redirect()->to(base_url('kasir'))->with('error', 'Diskon tidak boleh melebihi total belanja.');
        }
        if ($uangBayar < $totalBersih) {
            return redirect()->to(base_url('kasir'))->with('error', 'Uang tunai belum mencukupi total pembayaran.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $idProdukTerurut = array_keys($items);
        sort($idProdukTerurut, SORT_NUMERIC);
        foreach ($idProdukTerurut as $idProduk) {
            $produk = $db->query(
                'SELECT id_produk, stok FROM produk WHERE id_produk = ? FOR UPDATE',
                [$idProduk]
            )->getRowArray();
            if (! $produk || (int) $produk['stok'] < $items[$idProduk]['qty']) {
                $db->transRollback();
                return redirect()->to(base_url('kasir'))
                    ->with('error', 'Stok berubah dan tidak mencukupi. Periksa kembali keranjang.');
            }
        }

        $penjualanId = $this->penjualanModel->insert([
            'no_faktur' => $this->penjualanModel->generateNoFaktur(),
            'tanggal' => date('Y-m-d H:i:s'),
            'total_kotor' => $totalKotor,
            'diskon' => $diskon,
            'total_bersih' => $totalBersih,
            'uang_bayar' => $uangBayar,
            'uang_kembali' => $uangBayar - $totalBersih,
            'id_user' => $idUser,
        ]);

        if ($penjualanId === false) {
            $db->transRollback();
            return redirect()->to(base_url('kasir'))->with('error', 'Gagal menyimpan transaksi penjualan.');
        }

        foreach ($items as $idProduk => $item) {
            $inserted = $this->penjualanDetailModel->insert([
                'Id_penjualan' => (int) $penjualanId,
                'Id_produk' => $idProduk,
                'harga_satuan' => $item['harga_satuan'],
                'qty' => $item['qty'],
                'subtotal' => $item['subtotal'],
            ]);
            if ($inserted === false) {
                $db->transRollback();
                return redirect()->to(base_url('kasir'))->with('error', 'Gagal menyimpan rincian transaksi.');
            }

            $db->table('produk')
                ->set('stok', 'stok - ' . (int) $item['qty'], false)
                ->where('id_produk', $idProduk)
                ->where('stok >=', (int) $item['qty'])
                ->update();

            if ($db->affectedRows() !== 1) {
                $db->transRollback();
                return redirect()->to(base_url('kasir'))
                    ->with('error', 'Stok berubah saat pembayaran. Transaksi dibatalkan.');
            }
        }

        $db->transComplete();
        if (! $db->transStatus()) {
            return redirect()->to(base_url('kasir'))->with('error', 'Transaksi gagal dan perubahan telah dibatalkan.');
        }

        session()->remove('cart');
        return redirect()->to(base_url('kasir/struk/' . (int) $penjualanId));
    }

    public function struk(int $idPenjualan)
    {
        $penjualan = $this->penjualanModel->getByIdWithKasir($idPenjualan);
        if (! $penjualan) {
            return redirect()->to(base_url('kasir/riwayat'))->with('error', 'Transaksi tidak ditemukan.');
        }

        $toko = (new \App\Models\PengaturanModel())->getToko();

        return view('kasir/struk', [
            'title' => 'Struk Pembayaran - ' . $penjualan['no_faktur'],
            'penjualan' => $penjualan,
            'items' => $this->penjualanDetailModel->getItemByPenjualan($idPenjualan),
            'toko' => $toko,
        ]);
    }

    public function riwayat()
    {
        $perPage = 15;
        $riwayat = $this->penjualanModel->getRiwayatPaginated($perPage);
        $db = \Config\Database::connect();
        $totalOmzet = $db->table('penjualan')->selectSum('total_bersih')->get()->getRow();

        return view('kasir/riwayat', [
            'title' => 'Riwayat Transaksi Penjualan',
            'riwayat' => $riwayat,
            'pager' => $this->penjualanModel->pager,
            'total_omzet' => (float) ($totalOmzet->total_bersih ?? 0),
            'total_transaksi' => $db->table('penjualan')->countAllResults(),
        ]);
    }

    private function parseRupiahAmount(string $value): ?int
    {
        $value = trim($value);
        if ($value === '') {
            return 0;
        }
        if (preg_match('/^\d[\d.,]*$/D', $value) !== 1) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $value);
        if ($digits === '' || ! ctype_digit($digits) || \strlen($digits) > 10) {
            return null;
        }

        return (int) $digits;
    }
}
