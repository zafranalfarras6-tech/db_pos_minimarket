<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\SppdModel;

class Sppd extends BaseController
{
    protected $sppdModel;

    public function __construct()
    {
        $this->sppdModel = new SppdModel();
    }

    public function index()
    {
        return view('formsppd');
    }

    public function simpan()
    {
        $data = [
            'kode'          => $this->request->getPost('kode'),
            'agenda'        => $this->request->getPost('agenda'),
            'btransportasi' => $this->request->getPost('transportasi'),
            'bpenginapan'   => $this->request->getPost('penginapan'),
            'bpokok'        => $this->request->getPost('pokok'),
            'total'         => $this->request->getPost('total'),
        ];

        $simpan = $this->sppdModel->insert($data);

        if ($simpan == TRUE) {
            echo "<script>
            alert('data berhasil disimpan');
            window.location='/sppd/tampil';
            </script>";
        } else {
            echo "<script>
            alert('data gagal disimpan');
            window.location='/Sppd/sppd';
            </script>";
        }
    }

    public function tampil()
    {
        $data['sppdok'] = $this->sppdModel->findAll();
        return view('tampilsppd', $data);
    }

    public function hapus($id)
{
    $this->sppdModel->delete($id);
    return redirect()->to('/sppd/tampil');
}
}
