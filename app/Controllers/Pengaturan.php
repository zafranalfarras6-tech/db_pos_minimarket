<?php

namespace App\Controllers;

use App\Models\PengaturanModel;

class Pengaturan extends BaseController
{
    protected $pengaturanModel;

    public function __construct()
    {
        $this->pengaturanModel = new PengaturanModel();
    }

    public function index()
    {
        return view('pengaturan/index', [
            'title' => 'Konfigurasi Identitas Toko & Struk',
            'toko'  => $this->pengaturanModel->getToko(),
        ]);
    }

    public function simpan()
    {
        $rules = [
            'nama_toko' => 'required|min_length[3]',
            'alamat'    => 'required|min_length[5]',
            'telepon'   => 'required',
            'email'     => 'permit_empty|valid_email',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = [
            'id'               => 1,
            'nama_toko'        => trim((string) $this->request->getPost('nama_toko')),
            'tagline'          => trim((string) $this->request->getPost('tagline')),
            'alamat'           => trim((string) $this->request->getPost('alamat')),
            'telepon'          => trim((string) $this->request->getPost('telepon')),
            'email'            => trim((string) $this->request->getPost('email')),
            'pemilik_pimpinan' => trim((string) $this->request->getPost('pemilik_pimpinan')),
            'footer_struk'     => trim((string) $this->request->getPost('footer_struk')),
        ];

        if ($this->pengaturanModel->find(1)) {
            $this->pengaturanModel->update(1, $payload);
        } else {
            $this->pengaturanModel->insert($payload);
        }

        return redirect()->to(base_url('pengaturan'))->with('pesan', 'Konfigurasi toko berhasil disimpan!');
    }
}
