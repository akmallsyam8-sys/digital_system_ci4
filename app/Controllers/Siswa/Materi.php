<?php
namespace App\Controllers\Siswa;
use App\Controllers\BaseController;

class Materi extends \App\Controllers\Siswa {
    public function index() {
        if ($redirect = $this->requireSiswa()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_siswa = session()->get('id');
        
        // Dapatkan id_kelas siswa
        $siswa = $db->table('tb_siswa')->where('id', $id_siswa)->get()->getRowArray();
        $id_kelas = $siswa['id_kelas'] ?? 0;
        
        $materi = $db->query("
            SELECT mb.*, m.nama_mapel, g.nama as nama_guru
            FROM tb_materi_belajar mb
            JOIN tb_jadwal_mengajar j ON mb.id_jadwal = j.id
            JOIN tb_mata_pelajaran m ON j.id_mapel = m.id
            JOIN tb_guru g ON j.id_guru = g.id
            WHERE FIND_IN_SET(?, j.id_kelas)
            ORDER BY mb.tanggal_dibuat DESC
        ", [$id_kelas])->getResultArray();

        return view('siswa/materi', ['materi' => $materi]);
    }
}