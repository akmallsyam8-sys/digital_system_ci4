<?php
namespace App\Controllers\Guru;
use App\Controllers\BaseController;

class Ujian extends \App\Controllers\Guru {
    public function index() {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_guru = session()->get('id');
        
        $jadwal = $db->query("
            SELECT j.*, m.nama_mapel, k.nama_kelas 
            FROM tb_jadwal_mengajar j
            JOIN tb_mata_pelajaran m ON j.id_mapel = m.id
            JOIN tb_kelas k ON j.id_kelas = k.id
            WHERE j.id_guru = ?
        ", [$id_guru])->getResultArray();
        
        $ujian = $db->query("
            SELECT u.*, m.nama_mapel, k.nama_kelas,
            (SELECT COUNT(id) FROM tb_soal_ujian WHERE id_ujian = u.id) as total_soal
            FROM tb_ujian u
            JOIN tb_jadwal_mengajar j ON u.id_jadwal = j.id
            JOIN tb_mata_pelajaran m ON j.id_mapel = m.id
            JOIN tb_kelas k ON j.id_kelas = k.id
            WHERE j.id_guru = ?
            ORDER BY u.waktu_mulai DESC
        ", [$id_guru])->getResultArray();

        return view('guru/ujian', ['jadwal' => $jadwal, 'ujian' => $ujian]);
    }

    public function save() {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        $data = [
            'id_jadwal' => $this->request->getPost('id_jadwal'),
            'judul' => $this->request->getPost('judul'),
            'jenis_ujian' => $this->request->getPost('jenis_ujian'),
            'waktu_mulai' => $this->request->getPost('waktu_mulai'),
            'waktu_selesai' => $this->request->getPost('waktu_selesai'),
            'durasi_menit' => $this->request->getPost('durasi_menit')
        ];
        
        if ($id) { $db->table('tb_ujian')->where('id', $id)->update($data); } 
        else { $db->table('tb_ujian')->insert($data); }
        
        return redirect()->to('/guru/ujian')->with('success', 'Ujian berhasil disimpan.');
    }

    public function delete() {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        if ($id) $db->table('tb_ujian')->where('id', $id)->delete();
        return redirect()->to('/guru/ujian');
    }
}