<?php
namespace App\Controllers\Siswa;
use App\Controllers\BaseController;

class Ujian extends \App\Controllers\Siswa {
    public function index() {
        if ($redirect = $this->requireSiswa()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_siswa = session()->get('id');
        
        $siswa = $db->table('tb_siswa')->where('id', $id_siswa)->get()->getRowArray();
        $id_kelas = $siswa['id_kelas'] ?? 0;
        
        $ujian = $db->query("
            SELECT u.*, m.nama_mapel, g.nama as nama_guru,
            (SELECT SUM(skor) FROM tb_jawaban_ujian_siswa WHERE id_ujian = u.id AND id_siswa = ?) as skor_saya
            FROM tb_ujian u
            JOIN tb_jadwal_mengajar j ON u.id_jadwal = j.id
            JOIN tb_mata_pelajaran m ON j.id_mapel = m.id
            JOIN tb_guru g ON j.id_guru = g.id
            WHERE FIND_IN_SET(?, j.id_kelas)
            ORDER BY u.waktu_mulai DESC
        ", [$id_siswa, $id_kelas])->getResultArray();

        return view('siswa/ujian', ['ujian' => $ujian]);
    }
}