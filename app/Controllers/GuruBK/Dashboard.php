<?php

namespace App\Controllers\GuruBK;

use App\Controllers\BaseController;
use App\Models\PresensiSiswaModel;
use App\Models\SiswaModel;

class Dashboard extends \App\Controllers\GuruBK
{
    public function index()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $session = session();
        if (!$session->get('login') || $session->get('role') !== 'gurubk') {
            return redirect()->to(base_url('login'));
        }

        $presensiModel = new PresensiSiswaModel();
        $siswaModel = new SiswaModel();

        // Ambil jumlah total siswa
        $totalSiswa = $siswaModel->countAllResults();

        // Ambil data presensi hari ini
        $hariIni = date('Y-m-d');
        $hadir = $presensiModel->where('tanggal', $hariIni)->countAllResults();
        
        $absen = $totalSiswa - $hadir;

        return view('gurubk/dashboard', [
            'totalSiswa' => $totalSiswa,
            'hadir' => $hadir,
            'absen' => $absen > 0 ? $absen : 0
        ]);
    }
}
