<?php

namespace App\Controllers\Guru;

class Dashboard extends \App\Controllers\Guru
{
    public function index()
    {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }

        $id_guru = session()->get('id');

        $jadwalModel = new \App\Models\JadwalMengajarModel();
        $siswaModel = new \App\Models\SiswaModel();
        $materiModel = new \App\Models\MateriBelajarModel();

        // Kelas Diampu
        $jadwalData = $jadwalModel->where('id_guru', $id_guru)->findAll();
        $kelasDiampu = [];
        foreach ($jadwalData as $j) {
            if (!in_array($j['id_kelas'], $kelasDiampu)) {
                $kelasDiampu[] = $j['id_kelas'];
            }
        }
        $jumlahKelasDiampu = count($kelasDiampu);

        // Total Siswa
        $totalSiswa = 0;
        if ($jumlahKelasDiampu > 0) {
            $totalSiswa = $siswaModel->whereIn('id_kelas', $kelasDiampu)->countAllResults();
        }

        // Materi, Tugas, & Ujian Aktif
        $materiAktif = 0;
        $tugasAktif = 0;
        $ujianAktif = 0;
        if (!empty($jadwalData)) {
            $id_jadwals = array_column($jadwalData, 'id');
            if (!empty($id_jadwals)) {
                $materiAktif = $materiModel->whereIn('id_jadwal', $id_jadwals)->countAllResults();
                $tugasModel = new \App\Models\TugasModel();
                $ujianModel = new \App\Models\UjianModel();
                $tugasAktif = $tugasModel->whereIn('id_jadwal', $id_jadwals)->countAllResults();
                $ujianAktif = $ujianModel->whereIn('id_jadwal', $id_jadwals)->countAllResults();
            }
        }

        return view('guru/dashboard', [
            'kelasDiampu' => $jumlahKelasDiampu,
            'totalSiswa' => $totalSiswa,
            'materiAktif' => $materiAktif,
            'tugasAktif' => $tugasAktif,
            'ujianAktif' => $ujianAktif
        ]);
    }
}
