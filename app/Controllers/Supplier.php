<?php

namespace App\Controllers;

use App\Models\SupplierModel;

class Supplier extends BaseController
{
    protected $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $keyword = trim((string) ($this->request->getGet('cari') ?? ''));
        $perPage = 10;
        $db = \Config\Database::connect();

        return view('supplier/index', [
            'title' => 'Master Data Supplier',
            'daftar_supplier' => $this->supplierModel->getSupplierPaginated($perPage, $keyword),
            'pager' => $this->supplierModel->pager,
            'cari' => $keyword,
            'nomor_mulai' => ((int) ($this->request->getGet('page_supplier') ?? 1) - 1) * $perPage + 1,
            'total_supplier' => $db->table('supplier')->countAllResults(),
        ]);
    }

    public function tambah()
    {
        return view('supplier/form', [
            'title' => 'Tambah Supplier',
            'supplier' => [],
            'action' => base_url('supplier/simpan'),
            'is_edit' => false,
        ]);
    }

    public function simpan()
    {
        if (! $this->validate($this->supplierValidationRules())) {
            return redirect()->back()->withInput()
                ->with('error', 'Data supplier belum valid.')
                ->with('errors', $this->validator->getErrors());
        }

        $inserted = $this->supplierModel->insert($this->supplierInput());
        if ($inserted === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Supplier gagal disimpan.');
        }

        return redirect()->to(base_url('supplier'))->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $supplier = $this->supplierModel->find($id);
        if (! $supplier) {
            return redirect()->to(base_url('supplier'))->with('error', 'Supplier tidak ditemukan.');
        }

        return view('supplier/form', [
            'title' => 'Edit Supplier',
            'supplier' => $supplier,
            'action' => base_url('supplier/update/' . $id),
            'is_edit' => true,
        ]);
    }

    public function update(int $id)
    {
        if (! $this->supplierModel->find($id)) {
            return redirect()->to(base_url('supplier'))->with('error', 'Supplier tidak ditemukan.');
        }
        if (! $this->validate($this->supplierValidationRules($id))) {
            return redirect()->back()->withInput()
                ->with('error', 'Data supplier belum valid.')
                ->with('errors', $this->validator->getErrors());
        }

        if (! $this->supplierModel->update($id, $this->supplierInput())) {
            return redirect()->back()->withInput()->with('error', 'Supplier gagal diperbarui.');
        }

        return redirect()->to(base_url('supplier'))->with('success', 'Supplier berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        if (! $this->supplierModel->find($id)) {
            return redirect()->to(base_url('supplier'))->with('error', 'Supplier tidak ditemukan.');
        }
        if (! $this->supplierModel->delete($id)) {
            return redirect()->to(base_url('supplier'))->with('error', 'Supplier gagal dihapus.');
        }

        return redirect()->to(base_url('supplier'))->with('success', 'Supplier berhasil dihapus.');
    }

    private function supplierValidationRules(?int $id = null): array
    {
        $alamatRule = 'required|max_length[255]|is_unique[supplier.alamat_supplier]';
        if ($id !== null) {
            $alamatRule = "required|max_length[255]|is_unique[supplier.alamat_supplier,id_supplier,{$id}]";
        }

        return [
            'nama_supplier' => 'required|min_length[2]|max_length[100]',
            'alamat_supplier' => $alamatRule,
            'no_hp_supplier' => 'permit_empty|max_length[20]',
            'nama_kontak' => 'permit_empty|max_length[100]',
        ];
    }

    private function supplierInput(): array
    {
        return [
            'nama_supplier' => trim((string) $this->request->getPost('nama_supplier')),
            'alamat_supplier' => trim((string) $this->request->getPost('alamat_supplier')),
            'no_hp_supplier' => trim((string) $this->request->getPost('no_hp_supplier')) ?: null,
            'nama_kontak' => trim((string) $this->request->getPost('nama_kontak')) ?: null,
        ];
    }
}
