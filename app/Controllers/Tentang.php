<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Tentang extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Tentang Aplikasi'
        ];
        return view('tentang', $data);
    }
}
