<?php

namespace App\Controllers\Pendidikan;

use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends \App\Controllers\Pendidikan
{
    public function index()
    {
        if ($redirect = $this->requirePendidikan()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        
        $totalKelas = $db->table('tb_kelas')->countAllResults();
        $totalSiswa = $db->table('tb_siswa')->countAllResults();
        $totalMapel = $db->table('tb_mata_pelajaran')->countAllResults();
        $totalJadwal = $db->table('tb_jadwal_mengajar')->countAllResults();

        return view('pendidikan/dashboard', [
            'totalKelas' => $totalKelas,
            'totalSiswa' => $totalSiswa,
            'totalMapel' => $totalMapel,
            'totalJadwal' => $totalJadwal
        ]);
    }
}
