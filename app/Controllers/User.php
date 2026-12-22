<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('user/index', [
            'title' => 'Manajemen Pengguna',
            'daftar_user' => $this->userModel->orderBy('id_user', 'DESC')->findAll(),
        ]);
    }

    public function tambah()
    {
        return view('user/tambah', [
            'title' => 'Tambah Pengguna',
        ]);
    }

    public function simpan()
    {
        $input = $this->userInput();
        if (! $this->validate($this->userValidationRules(null, $input), $input)) {
            return redirect()->back()->withInput()
                ->with('error', 'Data pengguna belum valid.')
                ->with('errors', $this->validator->getErrors());
        }

        $inserted = $this->userModel->insert($this->accountFields($input));
        if ($inserted === false) {
            return redirect()->back()->withInput()->with('error', 'Pengguna gagal disimpan.');
        }

        return redirect()->to(base_url('user'))->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to(base_url('user'))->with('error', 'Pengguna tidak ditemukan.');
        }

        return view('user/edit', [
            'title' => 'Edit Pengguna',
            'user' => $user,
        ]);
    }

    public function update(int $id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to(base_url('user'))->with('error', 'Pengguna tidak ditemukan.');
        }

        $input = $this->userInput();
        if (! $this->validate($this->userValidationRules($id, $input), $input)) {
            return redirect()->back()->withInput()
                ->with('error', 'Data pengguna belum valid.')
                ->with('errors', $this->validator->getErrors());
        }

        if (
            $user['role'] === 'admin'
            && $input['role'] !== 'admin'
            && $this->countAdmins() <= 1
        ) {
            return redirect()->back()->withInput()
                ->with('error', 'Admin terakhir tidak dapat diubah menjadi role lain.');
        }

        $updated = $this->userModel->update($id, $this->accountFields($input));
        if (! $updated) {
            return redirect()->back()->withInput()->with('error', 'Perubahan pengguna gagal disimpan.');
        }

        return redirect()->to(base_url('user'))->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to(base_url('user'))->with('error', 'Pengguna tidak ditemukan.');
        }
        if ($id === (int) session()->get('id_user')) {
            return redirect()->to(base_url('user'))->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }
        if ($user['role'] === 'admin' && $this->countAdmins() <= 1) {
            return redirect()->to(base_url('user'))->with('error', 'Admin terakhir tidak dapat dihapus.');
        }
        if ($this->hasActivity($id)) {
            return redirect()->to(base_url('user'))
                ->with('error', 'Pengguna memiliki riwayat transaksi dan tidak dapat dihapus.');
        }
        if (! $this->userModel->delete($id)) {
            return redirect()->to(base_url('user'))->with('error', 'Pengguna gagal dihapus.');
        }

        return redirect()->to(base_url('user'))->with('success', 'Pengguna berhasil dihapus.');
    }

    private function userInput(): array
    {
        return [
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'username' => trim((string) $this->request->getPost('username')),
            'password' => (string) $this->request->getPost('password'),
            'password_confirm' => (string) $this->request->getPost('password_confirm'),
            'role' => trim((string) $this->request->getPost('role')),
        ];
    }

    private function userValidationRules(?int $id, array $input): array
    {
        $usernameRule = 'required|alpha_numeric_punct|min_length[3]|max_length[255]|is_unique[users.username]';
        if ($id !== null) {
            $usernameRule = "required|alpha_numeric_punct|min_length[3]|max_length[255]|is_unique[users.username,id_user,{$id}]";
        }

        $rules = [
            'nama_lengkap' => 'required|min_length[2]|max_length[100]',
            'username' => $usernameRule,
            'role' => 'required|in_list[admin,kasir,pimpinan]',
        ];

        if ($id === null || $input['password'] !== '' || $input['password_confirm'] !== '') {
            $rules['password'] = 'required|min_length[8]|max_length[255]';
            $rules['password_confirm'] = 'required|matches[password]';
        }

        return $rules;
    }

    private function accountFields(array $input): array
    {
        $data = [
            'nama_lengkap' => $input['nama_lengkap'],
            'username' => $input['username'],
            'role' => $input['role'],
        ];
        if ($input['password'] !== '') {
            $data['password'] = $input['password'];
        }

        return $data;
    }

    private function countAdmins(): int
    {
        return \Config\Database::connect()
            ->table('users')
            ->where('role', 'admin')
            ->countAllResults();
    }

    private function hasActivity(int $idUser): bool
    {
        $db = \Config\Database::connect();
        foreach (['penjualan', 'retur_barang', 'stock_opname', 'barang_masuk'] as $table) {
            if ($db->table($table)->where('id_user', $idUser)->countAllResults() > 0) {
                return true;
            }
        }

        return false;
    }
}
