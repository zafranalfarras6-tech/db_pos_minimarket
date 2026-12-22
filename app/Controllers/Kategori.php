<?php

namespace App\Controllers;
use App\models\KategoriModel;

use App\Controllers\BaseController;
   
use CodeIgniter\HTTP\ResponseInterface;

class Kategori extends BaseController
{
     protected $kategoriModel;


     public function __construct()
     {
        $this->kategoriModel =new KategoriModel();
     }
    public function index()
    {
        $data =[
            'title'         =>'Master Data Kategori',
            'daftar_kategori' => $this->kategoriModel
                                    ->orderBy('id_kategori','DESC')
                                    ->findAll()
        ];
        return view('kategori/index', $data);
    }
    public function tambah() {
    return view('kategori/tambah', ['title' => 'Tambah Kategori']);
    }

   // Tampilkan form tambah


// Proses simpan kategori baru 
public function simpan() 
{
    // 1. Definisikan aturan validasi
    $rules = [
        'nama_kategori' => [
            'rules'  => 'required|min_length[3]|is_unique[kategori.nama_kategori]',
            'errors' => [
                'required'   => 'Nama kategori wajib diisi.',
                'min_length' => 'Minimal 3 karakter.',
                'is_unique'  => 'Nama kategori ini sudah terdaftar!'
            ]
        ]
    ];

    // 2. Eksekusi validasi
    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    // 3. Simpan data ke tabel kategori via Model
    $this->kategoriModel->save([
       'nama_kategori' => trim($this->request->getPost('nama_kategori')),
        'keterangan'    => $this->request->getPost('keterangan')
    ]);

    // 4. Redirect kembali ke index dengan notifikasi flashdata
    return redirect()->to('kategori')->with('pesan', 'Kategori baru berhasil ditambahkan!');
}

public function edit($id) 
{ 
    $kategori = $this->kategoriModel->find($id); 

    if (!$kategori) { 
        return redirect()->to('kategori')->with("error", "Kategori tidak ditemukan!"); 
    }

    return view('kategori/edit', [
        'title'    => "Edit Kategori", 
        'kategori' => $kategori
    ]); 
}

// Proses simpan perubahan data 
public function update($id) 
{ 
    // Aturan validasi unik dengan mengabaikan ID saat ini 
    $rules = [ 
        'nama_kategori' => [ 
            'rules'  => "required|min_length[3]|is_unique[kategori.nama_kategori,id_kategori,{$id}]", 
            'errors' => [ 
                'required'   => 'Nama kategori wajib diisi.', 
                'min_length' => 'Minimal 3 karakter.', 
                'is_unique'  => 'Nama kategori sudah digunakan!' 
            ] 
        ] 
    ];

    if (!$this->validate($rules)) { 
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors()); 
    } 

    // Eksekusi UPDATE data ke MySQL 
    $this->kategoriModel->update($id, [
        'nama_kategori' => trim($this->request->getPost('nama_kategori')),
        'keterangan'    => $this->request->getPost('keterangan')
    ]); 

    return redirect()->to('kategori')->with("pesan", "Kategori berhasil diperbarui!");
}

/*
 * 6. DELETE: Menghapus Data Kategori Berdasarkan ID
 */
public function hapus($id) {
    // 1. Cek keberadaan data sebelum dihapus
    $kategori = $this->kategoriModel->find($id);

    if ($kategori) {
        // 2. Eksekusi query DELETE FROM kategori WHERE id_kategori = $id
        $this->kategoriModel->delete($id);

        return redirect()->to('kategori')->with(
            'pesan',
            'Kategori ' . esc($kategori['nama_kategori']) . ' berhasil dihapus.'
        );
    }

    // Jika ID tidak ditemukan di tabel
    return redirect()->to('kategori')->with('error', 'Kategori tidak ditemukan.');
}

}