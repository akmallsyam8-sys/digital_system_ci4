<?php
namespace App\Controllers\Guru;
use App\Controllers\BaseController;

class UjianKhusus extends \App\Controllers\Guru {
    public function index() {
        if ($redirect = $this->requireGuru()) { return $redirect; }
        
        $db = \Config\Database::connect();
        $id_guru = session()->get('id');
        
        helper('tahun');
        $tahun_aktif = get_tahun_aktif();
        $id_tahun = $tahun_aktif ? $tahun_aktif['id'] : 0;
        
        // Cari jadwal ujian khusus yang ditugaskan ke guru ini
        $jadwal = $db->query("
            SELECT j.*, k.nama_kelas, u.nama_ujian, u.kategori_ujian
            FROM tb_jadwal_ujian_khusus j
            JOIN tb_kelas k ON j.id_kelas = k.id
            JOIN tb_master_ujian_khusus u ON j.id_ujian = u.id
            WHERE j.id_guru = ? AND j.id_tahun_ajaran = ?
            ORDER BY k.nama_kelas ASC, u.nama_ujian ASC
        ", [$id_guru, $id_tahun])->getResultArray();
        
        return view('guru/ujian_khusus/index', ['jadwal' => $jadwal, 'tahun_aktif' => $tahun_aktif]);
    }
    
    public function input($id_jadwal) {
        if ($redirect = $this->requireGuru()) { return $redirect; }
        
        $db = \Config\Database::connect();
        $id_guru = session()->get('id');
        
        helper('tahun');
        $tahun_aktif = get_tahun_aktif();
        $semester = $tahun_aktif ? $tahun_aktif['semester'] : 'Ganjil';
        $nama_tahun = $tahun_aktif ? $tahun_aktif['nama_tahun'] : '-';
        
        // Verifikasi jadwal milik guru
        $jadwal = $db->query("
            SELECT j.*, k.nama_kelas, u.nama_ujian, u.kategori_ujian
            FROM tb_jadwal_ujian_khusus j
            JOIN tb_kelas k ON j.id_kelas = k.id
            JOIN tb_master_ujian_khusus u ON j.id_ujian = u.id
            WHERE j.id = ? AND j.id_guru = ?
        ", [$id_jadwal, $id_guru])->getRowArray();
        
        if (!$jadwal) {
            return redirect()->to('/guru/ujian_khusus')->with('error', 'Akses ditolak.');
        }
        
        $siswa = $db->query("
            SELECT s.id, s.nama, s.nis, n.nilai
            FROM tb_siswa s
            LEFT JOIN tb_nilai_ujian_khusus n ON s.id = n.id_siswa 
                AND n.id_jadwal_ujian = ? 
                AND n.semester = ?
            WHERE s.id_kelas = ?
            ORDER BY s.nama ASC
        ", [$id_jadwal, $semester, $jadwal['id_kelas']])->getResultArray();
        
        return view('guru/ujian_khusus/input', [
            'jadwal' => $jadwal, 
            'siswa' => $siswa, 
            'semester' => $semester,
            'tahun_ajaran' => $nama_tahun
        ]);
    }
    
    public function save() {
        if ($redirect = $this->requireGuru()) { return $redirect; }
        
        $db = \Config\Database::connect();
        $id_jadwal = $this->request->getPost('id_jadwal');
        $semester = $this->request->getPost('semester');
        $tahun_ajaran = $this->request->getPost('tahun_ajaran');
        $nilai = $this->request->getPost('nilai'); // Array: id_siswa => nilai
        
        $model = new \App\Models\NilaiUjianKhususModel();
        
        foreach ($nilai as $id_siswa => $skor) {
            if ($skor === '' || $skor === null) continue; // Jangan simpan kalau kosong (diisi guru lain)
            
            // Cek exist
            $cek = $db->table('tb_nilai_ujian_khusus')->where([
                'id_siswa' => $id_siswa,
                'id_jadwal_ujian' => $id_jadwal,
                'semester' => $semester
            ])->get()->getRowArray();
            
            if ($cek) {
                $model->update($cek['id'], ['nilai' => $skor]);
            } else {
                $model->insert([
                    'id_siswa' => $id_siswa,
                    'id_jadwal_ujian' => $id_jadwal,
                    'nilai' => $skor,
                    'semester' => $semester,
                    'tahun_ajaran' => $tahun_ajaran
                ]);
            }
        }
        
        return redirect()->to('/guru/ujian_khusus/input/' . $id_jadwal)->with('success', 'Nilai ujian berhasil disimpan.');
    }
}
