<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ReturBarangModel;
use App\Models\ProdukModel;
use App\Models\SupplierModel;

class Retur extends BaseController
{
    protected $returModel;
    protected $produkModel;
    protected $supplierModel;

    public function __construct()
    {
        $this->returModel = new ReturBarangModel();
        $this->produkModel = new ProdukModel();
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $keyword = trim((string) ($this->request->getGet('cari') ?? ''));
        $jenis = (string) ($this->request->getGet('jenis') ?? '');
        $tglAwal = (string) ($this->request->getGet('tgl_awal') ?? '');
        $tglAkhir = (string) ($this->request->getGet('tgl_akhir') ?? '');
        $perPage = 10;

        $daftarRetur = $this->returModel->getReturPaginated(
            $perPage,
            $keyword,
            $jenis,
            $tglAwal,
            $tglAkhir
        );

        $db = \Config\Database::connect();
        $data = [
            'title' => 'Data Retur Barang',
            'daftarRetur' => $daftarRetur,
            'pager' => $this->returModel->pager,
            'keyword' => $keyword,
            'jenis' => $jenis,
            'tglAwal' => $tglAwal,
            'tglAkhir' => $tglAkhir,
            'nomorMulai' => ((int) ($this->request->getGet('page_retur') ?? 1) - 1) * $perPage + 1,
            'countSupplier' => $db->table('retur_barang')->where('jenis_retur', 'retur_supplier')->countAllResults(),
            'countPelanggan' => $db->table('retur_barang')->where('jenis_retur', 'retur_pelanggan')->countAllResults(),
            'totalNilai' => (float) $db->table('retur_barang')->selectSum('total_nilai')->get()->getRow()->total_nilai,
            'countMenunggu' => $db->table('retur_barang')
                ->where('status', 'menunggu_pengganti')
                ->countAllResults(),
        ];

        return view('retur/index', $data);
    }

    public function detailAjax(int $id)
    {
        $detail = $this->returModel->getDetailById($id);
        if (! $detail) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => false,
                'message' => 'Data retur tidak ditemukan.',
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data' => $detail,
        ]);
    }

    public function tambah()
    {
        return view('retur/tambah', [
            'title' => 'Catat Retur Barang',
            'no_retur' => $this->returModel->generateNoRetur(),
            'daftar_produk' => $this->produkModel->orderBy('nama_produk', 'ASC')->findAll(),
            'daftar_supplier' => $this->supplierModel->orderBy('nama_supplier', 'ASC')->findAll(),
        ]);
    }

    public function simpan()
    {
        $jenisRetur = (string) $this->request->getPost('jenis_retur');
        $rules = [
            'no_retur' => ['rules' => 'required|is_unique[retur_barang.no_retur]'],
            'tanggal_retur' => ['rules' => 'required|valid_date'],
            'jenis_retur' => ['rules' => 'required|in_list[retur_supplier,retur_pelanggan]'],
            'id_produk' => ['rules' => 'required|is_not_unique[produk.id_produk]'],
            'jumlah' => ['rules' => 'required|integer|greater_than[0]'],
            'alasan' => ['rules' => 'required|min_length[5]'],
        ];
        if ($jenisRetur === 'retur_supplier') {
            $rules['id_supplier'] = ['rules' => 'required|is_not_unique[supplier.id_supplier]'];
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('error', 'Data retur belum valid.')
                ->with('errors', $this->validator->getErrors());
        }

        $idUser = (int) session('id_user');
        if ($idUser < 1) {
            return redirect()->back()->withInput()->with(
                'error',
                'Sesi petugas tidak valid. Silakan login kembali.'
            );
        }

        $idProduk = (int) $this->request->getPost('id_produk');
        $jumlah = (int) $this->request->getPost('jumlah');
        $db = \Config\Database::connect();
        $db->transStart();

        $produk = $db->query(
            'SELECT * FROM produk WHERE id_produk = ? FOR UPDATE',
            [$idProduk]
        )->getRowArray();
        if (! $produk) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Produk tidak ditemukan.');
        }
        if ($jenisRetur === 'retur_supplier' && (int) $produk['stok'] < $jumlah) {
            $db->transRollback();
            return redirect()->back()->withInput()->with(
                'error',
                'Stok tidak cukup untuk diretur ke supplier.'
            );
        }

        $hargaSatuan = $jenisRetur === 'retur_supplier'
            ? (float) $produk['harga_beli']
            : (float) $produk['harga_jual'];
        $totalNilai = $hargaSatuan * $jumlah;

        $inserted = $this->returModel->insert([
            'no_retur' => trim((string) $this->request->getPost('no_retur')),
            'tanggal_retur' => (string) $this->request->getPost('tanggal_retur'),
            'jenis_retur' => $jenisRetur,
            'id_produk' => $idProduk,
            'id_supplier' => $jenisRetur === 'retur_supplier'
                ? (int) $this->request->getPost('id_supplier')
                : null,
            'no_faktur_ref' => trim((string) ($this->request->getPost('no_faktur_ref') ?? '')) ?: null,
            'jumlah' => $jumlah,
            'harga_satuan' => $hargaSatuan,
            'total_nilai' => $totalNilai,
            'alasan' => trim((string) $this->request->getPost('alasan')),
            'status' => $jenisRetur === 'retur_supplier'
                ? 'menunggu_pengganti'
                : 'selesai',
            'id_user' => $idUser,
        ]);

        if ($jenisRetur === 'retur_supplier') {
            $updated = $db->table('produk')
                ->set('stok', 'GREATEST(0, stok - ' . $jumlah . ')', false)
                ->where('id_produk', $idProduk)
                ->where('stok >=', $jumlah)
                ->update();
        } else {
            $updated = $db->table('produk')
                ->set('stok', 'stok + ' . $jumlah, false)
                ->where('id_produk', $idProduk)
                ->update();
        }

        if ($inserted === false || $updated === false || $db->affectedRows() !== 1) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Transaksi retur gagal disimpan.');
        }

        $db->transComplete();
        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Transaksi retur gagal disimpan.');
        }

        return redirect()->to(base_url('transaksi/retur'))
            ->with('success', 'Data retur berhasil disimpan.');
    }

    public function tandaiSelesai(int $id)
    {
        $retur = $this->returModel->find($id);
        if (! $retur) {
            return redirect()->back()->with('error', 'Data retur tidak ditemukan.');
        }

        $this->returModel->update($id, ['status' => 'selesai']);
        return redirect()->to(base_url('transaksi/retur'))
            ->with('success', 'Status retur berhasil diselesaikan.');
    }

    public function hapus(int $id)
    {
        $retur = $this->returModel->find($id);
        if (! $retur) {
            return redirect()->back()->with('error', 'Data retur tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $db->transStart();
        $jumlah = (int) $retur['jumlah'];

        if ($retur['jenis_retur'] === 'retur_supplier') {
            $db->table('produk')
                ->set('stok', 'stok + ' . $jumlah, false)
                ->where('id_produk', (int) $retur['id_produk'])
                ->update();
        } else {
            $db->table('produk')
                ->set('stok', 'GREATEST(0, stok - ' . $jumlah . ')', false)
                ->where('id_produk', (int) $retur['id_produk'])
                ->update();
        }

        $this->returModel->delete($id);
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->with('error', 'Pembatalan retur gagal.');
        }

        return redirect()->to(base_url('transaksi/retur'))
            ->with('success', 'Nota retur dibatalkan dan stok dikembalikan.');
    }
}
