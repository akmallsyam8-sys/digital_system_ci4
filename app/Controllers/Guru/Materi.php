<?php
namespace App\Controllers\Guru;
use App\Controllers\BaseController;

class Materi extends \App\Controllers\Guru {
    public function index() {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_guru = session()->get('id'); // Assuming teacher id is in session
        
        // Fetch jadwal for this teacher
        $jadwal = $db->query("
            SELECT j.*, m.nama_mapel, k.nama_kelas 
            FROM tb_jadwal_mengajar j
            JOIN tb_mata_pelajaran m ON j.id_mapel = m.id
            JOIN tb_kelas k ON j.id_kelas = k.id
            WHERE j.id_guru = ?
        ", [$id_guru])->getResultArray();
        
        $materi = $db->query("
            SELECT mb.*, m.nama_mapel, k.nama_kelas
            FROM tb_materi_belajar mb
            JOIN tb_jadwal_mengajar j ON mb.id_jadwal = j.id
            JOIN tb_mata_pelajaran m ON j.id_mapel = m.id
            JOIN tb_kelas k ON j.id_kelas = k.id
            WHERE j.id_guru = ?
            ORDER BY mb.tanggal_dibuat DESC
        ", [$id_guru])->getResultArray();

        return view('guru/materi', ['jadwal' => $jadwal, 'materi' => $materi]);
    }

    public function save() {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        
        $data = [
            'id_jadwal' => $this->request->getPost('id_jadwal'),
            'judul' => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ];
        
        $file = $this->request->getFile('file_lampiran');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/materi', $newName);
            $data['file_lampiran'] = $newName;
        }

        if ($id) { $db->table('tb_materi_belajar')->where('id', $id)->update($data); } 
        else { $db->table('tb_materi_belajar')->insert($data); }
        
        return redirect()->to('/guru/materi')->with('success', 'Materi berhasil disimpan.');
    }

    public function delete() {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        if ($id) $db->table('tb_materi_belajar')->where('id', $id)->delete();
        return redirect()->to('/guru/materi');
    }
}