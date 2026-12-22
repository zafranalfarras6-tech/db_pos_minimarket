<?php

namespace App\Controllers;

use App\Models\PenjualanDetailModel;
use App\Models\PenjualanModel;
use App\Models\UserModel;

class Laporan extends BaseController
{
    protected PenjualanModel $penjualanModel;
    protected PenjualanDetailModel $penjualanDetailModel;
    protected UserModel $userModel;

    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
        $this->penjualanDetailModel = new PenjualanDetailModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return redirect()->to(base_url('laporan/penjualan'));
    }

    public function penjualan()
    {
        [$tglAwal, $tglAkhir, $idUser] = $this->getFilters();
        $laporan = $this->penjualanModel->getLaporanPenjualan($tglAwal, $tglAkhir, $idUser);

        return view('laporan/penjualan', [
            'title' => 'Laporan Penjualan',
            'laporan' => $laporan,
            'ringkasan' => $this->penjualanModel->getRingkasanLaporan($tglAwal, $tglAkhir, $idUser),
            'daftarKasir' => $this->userModel->orderBy('nama_lengkap', 'ASC')->findAll(),
            'tgl_awal' => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'id_user' => $idUser,
        ]);
    }

    public function detailAjax(int $idPenjualan)
    {
        $penjualan = $this->penjualanModel->getByIdWithKasir($idPenjualan);
        if (! $penjualan) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Transaksi tidak ditemukan.',
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'penjualan' => $penjualan,
            'items' => $this->penjualanDetailModel->getItemsByPenjualan($idPenjualan),
        ]);
    }

    public function cetakPenjualan()
    {
        [$tglAwal, $tglAkhir, $idUser] = $this->getFilters();

        return view('laporan/cetak_penjualan', [
            'title' => 'Cetak Laporan Penjualan',
            'laporan' => $this->penjualanModel->getLaporanPenjualan($tglAwal, $tglAkhir, $idUser),
            'ringkasan' => $this->penjualanModel->getRingkasanLaporan($tglAwal, $tglAkhir, $idUser),
            'tgl_awal' => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'toko' => (new \App\Models\PengaturanModel())->getToko(),
        ]);
    }

    public function exportExcel()
    {
        [$tglAwal, $tglAkhir, $idUser] = $this->getFilters();
        $laporan = $this->penjualanModel->getLaporanPenjualan($tglAwal, $tglAkhir, $idUser);
        $ringkasan = $this->penjualanModel->getRingkasanLaporan($tglAwal, $tglAkhir, $idUser);

        $lines = [];
        $lines[] = implode(';', ['No Faktur', 'Tanggal', 'Kasir', 'Omzet Kotor', 'Diskon', 'Pendapatan Bersih', 'Modal/HPP', 'Laba Kotor', 'Margin (%)']);
        foreach ($laporan as $row) {
            $modal = (float) ($row['total_modal'] ?? 0);
            $bersih = (float) $row['total_bersih'];
            $laba = $bersih - $modal;
            $margin = $bersih != 0 ? ($laba / $bersih) * 100 : 0;
            $lines[] = implode(';', [
                $row['no_faktur'],
                $row['tanggal'],
                $row['nama_kasir'] ?? 'Petugas',
                number_format((float) $row['total_kotor'], 2, '.', ''),
                number_format((float) $row['diskon'], 2, '.', ''),
                number_format($bersih, 2, '.', ''),
                number_format($modal, 2, '.', ''),
                number_format($laba, 2, '.', ''),
                number_format($margin, 2, '.', ''),
            ]);
        }
        $lines[] = implode(';', [
            'TOTAL',
            $tglAwal . ' s/d ' . $tglAkhir,
            '',
            number_format((float) $ringkasan['omzet_kotor'], 2, '.', ''),
            number_format((float) $ringkasan['total_diskon'], 2, '.', ''),
            number_format((float) $ringkasan['pendapatan_bersih'], 2, '.', ''),
            number_format((float) $ringkasan['total_modal'], 2, '.', ''),
            number_format((float) $ringkasan['laba_kotor'], 2, '.', ''),
            number_format((float) $ringkasan['margin'], 2, '.', ''),
        ]);

        $csv = "\xEF\xBB\xBF" . implode("\r\n", $lines);
        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan_penjualan_' . $tglAwal . '_sd_' . $tglAkhir . '.csv"')
            ->setBody($csv);
    }

    private function getFilters(): array
    {
        $tglAwal = trim((string) $this->request->getGet('tgl_awal'));
        $tglAkhir = trim((string) $this->request->getGet('tgl_akhir'));
        $idUser = (int) $this->request->getGet('id_user');

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglAwal) || ! strtotime($tglAwal)) {
            $tglAwal = date('Y-m-01');
        }
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglAkhir) || ! strtotime($tglAkhir)) {
            $tglAkhir = date('Y-m-d');
        }
        if ($tglAwal > $tglAkhir) {
            $tglAwal = $tglAkhir;
        }

        return [$tglAwal, $tglAkhir, $idUser > 0 ? $idUser : 0];
    }
}
