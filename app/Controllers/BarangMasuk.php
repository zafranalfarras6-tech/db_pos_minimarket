<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BarangMasukModel;
use CodeIgniter\Files\FileSizeUnit;
use CodeIgniter\HTTP\ResponseInterface;

class BarangMasuk extends BaseController
{
    protected $barangMasukModel;
    protected $produkModel;
    protected $supplierModel;
    
    public function __construct()
    {
        $this->barangMasukModel = new BarangMasukModel();
        $this->produkModel = new ProdukModel();
        $this->supplierModel = new SupplierModel();
    }
    public function index()
    {
    $keyword = trim((string)($this->request->getGet('cari') ?? ''));
    $tglAwal = trim((string)($this->request->getGet('tgl_awal') ?? ''));
    $tglAkhir = trim((string)($this->request->getGet('tgl_akhir') ?? ''));
    $perPage = 10;
    $daftar_barang_masuk = $this->barangMasukModel->getBarangMasukPaginated($perPage, $keyword, $tglAwal,
     $tglAkhir);
     $page = max(1, (int) ($this->request->getGet('page_barang_masuk') ?? 1));
     $nomor_mulai = ($page - 1) * $perPage + 1;
     $today = date('Y-m-d');
     $next30Days = date('Y-m-d', strtotime('+30 days'));
     $countExspired =$db->table('produk')
     ->where('tgl_expired >=', $today)
     ->where('tgl_expired <=', $next30Days)
     ->countAllResults();
    }
 
    public fuction detailAjax($id)
    {
        $detail = $this->barangMasukModel->getDetailById($id);
        if (!detail){
            return $this->respnonse->setJsoon([
                'status' => 'false',
                'message' => 'Data Transaksi tidak ditemukan.'
            ])->setStatusCode(404);
        } 
        return $this->response->setJSON([
            'status' => 'true',
            'data' => $detail
        ]);
    }

    public function tambah()
    {
        return view('barang_masuk/tambah',[
            'title' => 'Pencatatan Barang Masuk Baru(restock)',
            'no_faktur_auto' => $this->barangMasukModel->generateNoFaktur(),
            'daftar_produk' => $this->produkModel->orderBy('nama_produk', 'asc')->findAll(),
            'daftar_supplier' => $this->supplierModel->orderBy('nama_supplier', 'asc')->findAll()
        ]);
        
    }

    $rules =[
        'no_faktur' => ['rules' => 'required'],
        'tgl_masuk' => ['rules' => 'required|valid_date'],;    
        'id_supplier' => ['rules' => 'required|is_not_unique[supplier.id_supplier]'],
        'id_produk' 1=> ['rules' => 'required|is_not_unique[produk.id_produk]'],
        'jumlah'         => ['rules' => 'required|integer|greater_than[0]'],
        'harga_beli' => ['rules' => 'required|integer|greater_than_equal_to[0]'],
        'tgl_expired' => ['rules' => 'required|valid_date'],
    ];

    $db = \Config\Database::connect();
    $db->transStart();

    $this->barangMasukModel->insert([
        'no_faktur' => $nofaktur,
        'tgl_masuk' => $tgl_masuk,
        'id_supplier' => $id_supplier,
        'id_produk' => $id_supplier,
        'jumlah' => $jumlah,
        'harga_beli' => $harga_beli,
        'total_biaya' => $total_biaya,
        'tgl_expired' => $tgl_expired,
        'id_user' => $this->session->get('id_user'),
        'keterangan' => trim((string)($this->request->getPost('keterangan') ?? '')),
    ]);
    $updateData = [
        'harga_beli' => $harga_beli;
        if(empty($tglExpiredVal)){$updateData['tgl_expired'] = $tglExpiredVal;}
        
        $db->table('produk')
        ->set('stok', "stok +  ($jumlah)", false)
        ->set($updateData)
        ->where('id_produk', $id_produk)
        ->update();

        $db->transComplete();
        $newJumlah =(int)$this->request->getPost('jumlah');
        $oldJumlah = (int)$this->oldRecord['jumlah'];
        $selisihqty = $newJumlah - $oldJumlah;

        $db = \Config\Database::connect();
        $db->transStart();
        $this->barangMasukModel->update($id, [
            'no_faktur' => $nofaktur,'jumlah' => $newJumlah,'harga_beli' => $harga_beli,'total_biaya' => $newJumlah * $harga_beli,'tgl_expired' => $tgl_expired,'keterangan' => trim((string)($this->request->getPost('keterangan') ?? '')),
    ]);
    public function hapus($id)
    {
        $Masuk = $this->barangMasukModel->find($id);
        if (!$Masuk) {
            return redirect()->to(base_url('barang_masuk'))->with('error', 'Data Transaksi tidak ditemukan.');
        }
        $db = \Config\Database::connect();
        $db->transStart();
        $jumlahBatal =(int) $Masuk['jumlah'];
        $idProduk = (int) $Masuk['id_produk'];

        $db->table('produk')
        ->set('stok', "GREATEST(0, stok - ($jumlahBatal))", false)
        ->where('id_produk', $idProduk)
        ->update();
        $this->barangMasukModel->delete($id);
        $db->transComplete();
        return redirect()->to(base_url('barang_masuk'))->with('pesan',"Data {$masuk['no_faktur']} Dihapus & dikurangi-{$jumlahBatal} Unit.");
    }
}
