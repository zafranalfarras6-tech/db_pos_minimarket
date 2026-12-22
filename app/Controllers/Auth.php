<?php

namespace App\Controllers;
use App\Models\userModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;


class Auth extends BaseController
{

protected $userModel;

       public function __construct()
{
    $this->userModel = new \App\Models\UserModel(); // Pastikan huruf besar/kecilnya pas
}
    public function login()
    {
        if(session()->get('isLoggedIn')){
            if(session()->get('role') ==='kasir'){
              return redirect()->to(base_url('kasir')) ; 

            }
            return redirect()->to(base_url('/'));
        }

        $data = [
            'title'         =>'login petugas - Smart Post Minimarket',
            'validation'    => \config\Services::validation()
        ];
        return view('auth/login',$data);
    }


    public function prosesLogin()
    {
        // 1. Validasi input form
        $rules = [
            'username' => 'required',
            'password' => 'required'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $username = trim($this->request->getPost('username'));
        $password = trim($this->request->getPost('password'));

        // 2. Ambil data user berdasarkan username dari model
        $user = $this->userModel->getUserByUsername($username);

        if (! $user) {
            return redirect()->back()->with('error', 'Username tidak terdaftar!');
        }

        // 3. Cek password (mendukung password_verify, teks biasa, atau huruf kapital)
        $isPasswordValid = password_verify($password, $user['password']) 
                           || ($password === $user['password']) 
                           || (strtoupper($password) === $user['password']);

        if (! $isPasswordValid) {
            return redirect()->back()->with('error', 'Password salah!');
        }

        // 4. Jika lolos, simpan data ke dalam Session
        session()->set([
            'id_user'      => $user['id_user'] ?? $user['id'], // Sesuaikan primary key tabel Anda
            'username'     => $user['username'],
            'nama_lengkap' => $user['nama_lengkap'],
            'role'         => $user['role'],
            'isLoggedIn'   => true               
        ]);

        // 5. Arahkan halaman sesuai role user
        if ($user['role'] === 'kasir') {
            return redirect()->to(base_url('kasir'));
        }
        
        return redirect()->to(base_url('/'));
    }
    public function logout()
    {
        session()->destroy(); return redirect()->to('login');    
    }
}

