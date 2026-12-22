<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Beranda | Univ Jayanusa',
            'header' => 'Selamat Datang di Minimarket Jaya',
            'deskripsi' => 'Sistem POS & Investaris Minimarket Kampus.',
            'waktu_akses' => date('d F Y, H:i') . ' WIB'
   ];

   return view('home' ,$data);

   
    }
}