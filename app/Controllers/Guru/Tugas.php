<?php
namespace App\Controllers\Guru;
use App\Controllers\BaseController;

class Tugas extends \App\Controllers\Guru {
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
        
        $tugas = $db->query("
            SELECT t.*, m.nama_mapel, k.nama_kelas,
            (SELECT COUNT(id) FROM tb_pengumpulan_tugas WHERE id_tugas = t.id) as total_kumpul
            FROM tb_tugas t
            JOIN tb_jadwal_mengajar j ON t.id_jadwal = j.id
            JOIN tb_mata_pelajaran m ON j.id_mapel = m.id
            JOIN tb_kelas k ON j.id_kelas = k.id
            WHERE j.id_guru = ?
            ORDER BY t.batas_waktu DESC
        ", [$id_guru])->getResultArray();

        return view('guru/tugas', ['jadwal' => $jadwal, 'tugas' => $tugas]);
    }

    public function save() {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        $data = [
            'id_jadwal' => $this->request->getPost('id_jadwal'),
            'judul_tugas' => $this->request->getPost('judul_tugas'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'batas_waktu' => $this->request->getPost('batas_waktu'),
            'jenis_pengumpulan' => $this->request->getPost('jenis_pengumpulan') ?? 'file'
        ];
        
        $file = $this->request->getFile('file_lampiran');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/tugas', $newName);
            $data['file_lampiran'] = $newName;
        }

        if ($id) { $db->table('tb_tugas')->where('id', $id)->update($data); } 
        else { $db->table('tb_tugas')->insert($data); }
        
        return redirect()->to('/guru/tugas')->with('success', 'Tugas berhasil disimpan.');
    }

    public function delete() {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        if ($id) $db->table('tb_tugas')->where('id', $id)->delete();
        return redirect()->to('/guru/tugas');
    }
}