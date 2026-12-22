<?php

namespace App\Controllers;

use App\Models\StockOpnameModel;
use App\Models\ProdukModel;

class StockOpname extends BaseController
{
    protected $opnameModel;
    protected $produkModel;

    public function __construct()
    {
        $this->opnameModel = new StockOpnameModel();
        $this->produkModel = new ProdukModel();
    }

    public function index()
    {
        $keyword = trim((string) ($this->request->getGet('cari') ?? ''));
        $statusSelisih = (string) ($this->request->getGet('status_selisih') ?? '');
        $tglAwal = (string) ($this->request->getGet('tgl_awal') ?? '');
        $tglAkhir = (string) ($this->request->getGet('tgl_akhir') ?? '');
        $perPage = 10;

        $daftarOpname = $this->opnameModel->getOpnamePaginated(
            $perPage,
            $keyword,
            $statusSelisih,
            $tglAwal,
            $tglAkhir
        );
        $page = max(1, (int) ($this->request->getGet('page_opname') ?? 1));
        $db = \Config\Database::connect();

        $totalNilaiRow = $db->table('stock_opname')
            ->selectSum('nilai_selisih')
            ->get()
            ->getRow();

        return view('stock_opname/index', [
            'title' => 'Stock Opname & Penyesuaian Stok',
            'daftar_opname' => $daftarOpname,
            'pager' => $this->opnameModel->pager,
            'cari' => $keyword,
            'status_selisih' => $statusSelisih,
            'tgl_awal' => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'nomor_mulai' => ($page - 1) * $perPage + 1,
            'total_filtered' => $this->opnameModel->pager->getTotal('opname'),
            'total_opname' => $this->opnameModel->countAll(),
            'total_minus' => $db->table('stock_opname')->where('selisih <', 0)->countAllResults(),
            'total_plus' => $db->table('stock_opname')->where('selisih >', 0)->countAllResults(),
            'total_nilai_selisih' => (float) ($totalNilaiRow->nilai_selisih ?? 0),
        ]);
    }

    public function detailAjax(int $id)
    {
        $detail = $this->opnameModel->getDetailById($id);
        if (! $detail) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => false,
                'message' => 'Data stock opname tidak ditemukan.',
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data' => $detail,
        ]);
    }

    public function tambah()
    {
        return view('stock_opname/tambah', [
            'title' => 'Input Stock Opname Baru',
            'no_opname_auto' => $this->opnameModel->generateNoOpname(),
            'daftar_produk' => $this->produkModel->orderBy('nama_produk', 'ASC')->findAll(),
            'validation' => \Config\Services::validation(),
        ]);
    }

    public function simpan()
    {
        $rules = [
            'tanggal_opname' => ['rules' => 'required|valid_date'],
            'id_produk' => ['rules' => 'required|is_not_unique[produk.id_produk]'],
            'stok_fisik' => ['rules' => 'required|integer|greater_than_equal_to[0]'],
            'tgl_expired_baru' => ['rules' => 'permit_empty|valid_date'],
            'alasan' => ['rules' => 'required|min_length[3]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with(
                'error',
                'Data stock opname belum valid.'
            )->with('errors', $this->validator->getErrors());
        }

        $idUser = (int) session()->get('id_user');
        if ($idUser < 1) {
            return redirect()->back()->withInput()->with(
                'error',
                'Sesi petugas tidak valid. Silakan login kembali.'
            );
        }

        $idProduk = (int) $this->request->getPost('id_produk');
        $stokFisik = (int) $this->request->getPost('stok_fisik');
        $tglExpiredBaru = trim((string) $this->request->getPost('tgl_expired_baru')) ?: null;
        $produk = $this->produkModel->find($idProduk);

        if (! $produk) {
            return redirect()->back()->withInput()->with('error', 'Produk tidak ditemukan.');
        }

        $stokSistem = (int) $produk['stok'];
        $selisih = $stokFisik - $stokSistem;
        $hargaBeli = (float) $produk['harga_beli'];
        $nilaiSelisih = $selisih * $hargaBeli;

        $db = \Config\Database::connect();
        $db->transStart();

        $inserted = $this->opnameModel->insert([
            'no_opname' => $this->opnameModel->generateNoOpname(),
            'tanggal_opname' => (string) $this->request->getPost('tanggal_opname'),
            'id_produk' => $idProduk,
            'stok_sistem' => $stokSistem,
            'stok_fisik' => $stokFisik,
            'selisih' => $selisih,
            'harga_beli' => $hargaBeli,
            'nilai_selisih' => $nilaiSelisih,
            'tgl_expired_baru' => $tglExpiredBaru,
            'alasan' => trim((string) $this->request->getPost('alasan')),
            'id_user' => $idUser,
        ]);

        $updateProduk = ['stok' => $stokFisik];
        if ($tglExpiredBaru !== null) {
            $updateProduk['tgl_expired'] = $tglExpiredBaru;
        }
        $updated = $db->table('produk')->where('id_produk', $idProduk)->update($updateProduk);

        $db->transComplete();
        if ($inserted === false || $updated === false || ! $db->transStatus()) {
            return redirect()->back()->withInput()->with(
                'error',
                'Gagal menyimpan data stock opname.'
            );
        }

        return redirect()->to(base_url('transaksi/stock-opname'))
            ->with('success', 'Stock opname berhasil disimpan dan stok produk telah disesuaikan.');
    }

    public function hapus(int $id)
    {
        $opname = $this->opnameModel->find($id);
        if (! $opname) {
            return redirect()->to(base_url('transaksi/stock-opname'))
                ->with('error', 'Data stock opname tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $db->transStart();
        $selisih = (int) $opname['selisih'];
        $db->table('produk')
            ->set('stok', 'GREATEST(0, stok - (' . $selisih . '))', false)
            ->where('id_produk', (int) $opname['id_produk'])
            ->update();
        $this->opnameModel->delete($id);
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->to(base_url('transaksi/stock-opname'))
                ->with('error', 'Gagal membatalkan stock opname.');
        }

        return redirect()->to(base_url('transaksi/stock-opname'))
            ->with('success', 'Catatan stock opname dibatalkan '
                . 'dan stok produk dikembalikan.');
    }
}
