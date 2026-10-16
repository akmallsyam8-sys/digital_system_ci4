<?php

namespace App\Controllers\Siswa;

class Dashboard extends \App\Controllers\Siswa
{
    public function index()
    {
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }

        helper('poin');
        
        $db = \Config\Database::connect();
        $id_siswa = session()->get('id');
        $nama_siswa = session()->get('nama');
        
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 0;
        
        $poin_data = hitung_poin_santri($id_siswa, $id_tahun_ajaran);
        
        // Fetch real data
        $tugasSelesai = $db->table('tb_pengumpulan_tugas')->where('id_siswa', $id_siswa)->countAllResults();
        
        $kehadiranHadir = $db->table('tb_presensi_siswa')
                             ->where('id_siswa', $id_siswa)
                             ->where('status', 'H')
                             ->countAllResults();
                             
        $totalPresensi = $db->table('tb_presensi_siswa')
                             ->where('id_siswa', $id_siswa)
                             ->countAllResults();
                             
        $persentaseHadir = $totalPresensi > 0 ? round(($kehadiranHadir / $totalPresensi) * 100) : 0;
        
        $siswa = $db->table('tb_siswa')->where('id', $id_siswa)->get()->getRowArray();
        $status_absen = $siswa['status_absen'] ?? 'aktif';

        return view('siswa/dashboard', [
            'poin_data' => $poin_data,
            'nama_siswa' => $nama_siswa,
            'status_absen' => $status_absen,
            'tugasSelesai' => $tugasSelesai,
            'persentaseHadir' => $persentaseHadir
        ]);
    }
}
