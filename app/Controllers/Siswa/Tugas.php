<?php
namespace App\Controllers\Siswa;
use App\Controllers\BaseController;

class Tugas extends \App\Controllers\Siswa {
    public function index() {
        if ($redirect = $this->requireSiswa()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_siswa = session()->get('id');
        
        $siswa = $db->table('tb_siswa')->where('id', $id_siswa)->get()->getRowArray();
        $id_kelas = $siswa['id_kelas'] ?? 0;
        
        $tugas = $db->query("
            SELECT t.*, m.nama_mapel, g.nama as nama_guru,
            (SELECT nilai FROM tb_pengumpulan_tugas WHERE id_tugas = t.id AND id_siswa = ?) as nilai_saya,
            (SELECT file_jawaban FROM tb_pengumpulan_tugas WHERE id_tugas = t.id AND id_siswa = ?) as file_saya
            FROM tb_tugas t
            JOIN tb_jadwal_mengajar j ON t.id_jadwal = j.id
            JOIN tb_mata_pelajaran m ON j.id_mapel = m.id
            JOIN tb_guru g ON j.id_guru = g.id
            WHERE FIND_IN_SET(?, j.id_kelas)
            ORDER BY t.batas_waktu DESC
        ", [$id_siswa, $id_siswa, $id_kelas])->getResultArray();

        return view('siswa/tugas', ['tugas' => $tugas]);
    }

    public function kumpul() {
        if ($redirect = $this->requireSiswa()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_siswa = session()->get('id');
        $id_tugas = $this->request->getPost('id_tugas');
        
        $file = $this->request->getFile('file_jawaban');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/jawaban', $newName);
            
            $db->table('tb_pengumpulan_tugas')->insert([
                'id_tugas' => $id_tugas,
                'id_siswa' => $id_siswa,
                'file_jawaban' => $newName,
                'waktu_kumpul' => date('Y-m-d H:i:s')
            ]);
            return redirect()->to('/siswa/tugas')->with('success', 'Tugas berhasil dikumpulkan.');
        }
        return redirect()->to('/siswa/tugas')->with('error', 'Gagal mengunggah file.');
    }
}