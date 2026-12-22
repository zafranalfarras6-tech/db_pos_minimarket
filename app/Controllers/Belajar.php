<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Belajar extends BaseController
{
    public function index()
    {
        $data = [
        'judul' => 'HALAMAN BELAJAR',
        'Nama'  => 'Bram Setiawan',
        'Pesan' => 'Selamat Datang di halaman belajar'
        ];
        return view('belajar', $data);
    }
}
