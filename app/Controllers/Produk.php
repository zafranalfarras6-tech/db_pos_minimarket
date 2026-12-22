<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\ProdukModel;
use CodeIgniter\HTTP\ResponseInterface;

class Produk extends BaseController
{
    protected $produkModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->produkModel =new ProdukModel();
        $this->kategoriModel = new KategoriModel();
    }
    public function index()
    {
        $keyword= trim((string)($this->request->getGet('cari')??''));
        $perPage =10;
        $daftar_produk =$this->produkModel->getProdukPaginated($perPage,$keyword);

        $page =(int) ($this->request->getGet('page produk') ?? 1);
        if ($page<1) $page =1;
        $nomor_mulai = ($page - 1) * $perPage +1;
       $data =[
        'title' =>'Master Data Produk',
        'daftar_produk' => $this->produkModel->getProdukWithkategori(),
        'produk' =>$daftar_produk,
        'pager'     =>$this->produkModel->pager,
        'cari'      =>$keyword,
        'nomor_mulai'=>$nomor_mulai,
        'total_filtered'=>$this->produkModel->pager->getTotal('produk'),
        'total_semua' =>$this->produkModel->countAll()
       ];
       return view ('produk/index', $data);
    }


    public function tambah()
    {
        $data =[
            'title'         =>'Tambah Produk Baru',
           'daftar_kategori' => $this->kategoriModel->findAll(),
            'validation'    => \config\Services::validation()
        ];
        return view ('produk/tambah',$data);
    }
    
    public function simpan()
{
    // 1. Definisi aturan validasi beserta pesan error kustom bahasa Indonesia
    $rules = [
        'barcode' => [
            'rules'  => 'required|is_unique[produk.barcode]',
            'errors' => [
                'required'  => 'Barcode wajib diisi.',
                'is_unique' => 'Barcode ini sudah terdaftar!'
            ]
        ],
        'nama_produk' => [
            'rules'  => 'required|min_length[3]',
            'errors' => [
                'required'   => 'Nama produk wajib diisi.',
                'min_length' => 'Nama produk minimal harus 3 karakter.'
            ]
        ],
        'id_kategori' => [
            'rules'  => 'required',
            'errors' => [
                'required' => 'Silakan pilih kategori.'
            ]
        ],
        'harga_beli' => [
            'rules'  => 'required|numeric|greater_than_equal_to[0]',
            'errors' => [
                'required'              => 'Harga beli wajib diisi.',
                'numeric'               => 'Harga beli harus berupa angka.',
                'greater_than_equal_to' => 'Harga beli tidak boleh minus.'
            ]
        ],
        'harga_jual' => [
            'rules'  => 'required|numeric|greater_than_equal_to[0]',
            'errors' => [
                'required'              => 'Harga jual wajib diisi.',
                'numeric'               => 'Harga jual harus berupa angka.',
                'greater_than_equal_to' => 'Harga jual tidak boleh minus.'
            ]
        ],
        'stok' => [
            'rules'  => 'required|integer|greater_than_equal_to[0]',
            'errors' => [
                'required'              => 'Stok wajib diisi.',
                'integer'               => 'Stok harus berupa bilangan bulat.',
                'greater_than_equal_to' => 'Stok tidak boleh minus.'
            ]
        ],
        'satuan' => [
            'rules'  => 'required',
            'errors' => [
                'required' => 'Satuan wajib diisi.'
            ]
        ]
    ];

    // 2. Jalankan validasi
    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    // 3. Ambil data input sekaligus dan bersihkan spasi (trim)
    $data = $this->request->getPost([
        'barcode', 'nama_produk', 'id_kategori', 'harga_beli', 'harga_jual', 'stok', 'satuan'
    ]);
    
    // Otomatis trim untuk semua data berbasis teks
    $data['barcode']     = trim($data['barcode']);
    $data['nama_produk'] = trim($data['nama_produk']);

    // 4. Simpan ke database
    $this->produkModel->save($data);

    // 5. Redirect dengan pesan sukses
    return redirect()->to('produk')->with('pesan', 'Produk baru berhasil disimpan ke katalog!');
}


// 4. UPDATE VIEW: Form Edit Produk
public function edit($id)
{
    $produk = $this->produkModel->find($id);
    if (!$produk) {
        return redirect()->to('produk')->with('error', 'Produk tidak ditemukan!');
    }

    $data = [
        'title'           => 'Edit Produk',
        'produk'          => $produk,
        'daftar_kategori' => $this->kategoriModel->findAll()
    ];
    return view('produk/edit', $data);
}


/**
     * 5. UPDATE PROCESS: Perbarui Data Produk ke MySQL (Dengan Trik Ignore ID)[cite: 16]
     */
    public function update($id)
    {
        $rules = [
            'barcode'     => [
                'rules'  => "required|is_unique[produk.barcode,id_produk,{$id}]",
                'errors' => ['is_unique' => 'Barcode ini sudah dipakai produk lain!']
            ],
            'nama_produk' => 'required|min_length[3]',
            'id_kategori' => 'required',
            'harga_beli'  => 'required|numeric|greater_than_equal_to[0]',
            'harga_jual'  => 'required|numeric|greater_than_equal_to[0]',
            'stok'        => 'required|integer|greater_than_equal_to[0]',
            'satuan'      => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Method bawaan Model: update($id, $data)[cite: 8, 16]
        $this->produkModel->update($id, [
            'barcode'     => trim($this->request->getPost('barcode')),
            'nama_produk' => trim($this->request->getPost('nama_produk')),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'harga_beli'  => $this->request->getPost('harga_beli'),
            'harga_jual'  => $this->request->getPost('harga_jual'),
            'stok'        => $this->request->getPost('stok'),
            'satuan'      => $this->request->getPost('satuan')
        ]);

        return redirect()->to('produk')->with('pesan', 'Data produk berhasil diperbarui!');
    }



    /**
 * 6. DELETE: Menghapus Produk dari Database
 */
public function hapus($id)
{
    // 1. Cek keberadaan produk menggunakan method find($id)
    $produk = $this->produkModel->find($id);
    if (!$produk) {
        return redirect()->to('produk')->with('error', 'Produk tidak ditemukan!');
    }

    // 2. Eksekusi penghapusan menggunakan method delete($id)
    $this->produkModel->delete($id);

    // 3. Beri notifikasi nama produk yang terhapus
    return redirect()->to('produk')->with(
        'pesan',
        'Barang "' . esc($produk['nama_produk']) . '" berhasil dihapus.'
    );
}

}
