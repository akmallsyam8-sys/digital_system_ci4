<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;

class Nilai extends \App\Controllers\Guru
{
    public function index()
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_guru = session()->get('id');

        $tahun_aktif = get_tahun_aktif();
        $id_tahun = $tahun_aktif ? $tahun_aktif['id'] : 0;

        // Get Jadwal Mengajar (Kelas & Mapel) for this Guru based on active/selected academic year
        $jadwal = $db->query("
            SELECT DISTINCT k.id as id_kelas, m.id as id_mapel, m.nama_mapel, k.nama_kelas 
            FROM tb_jadwal_mengajar j
            JOIN tb_mata_pelajaran m ON FIND_IN_SET(m.id, j.id_mapel)
            JOIN tb_kelas k ON FIND_IN_SET(k.id, j.id_kelas)
            WHERE j.id_guru = ? AND j.id_tahun_ajaran = ? AND m.is_tampil_rapor = 1
            
            UNION
            
            SELECT p.id_kelas, p.id_mapel, m.nama_mapel, k.nama_kelas
            FROM tb_penugasan_ujian p
            JOIN tb_mata_pelajaran m ON m.id = p.id_mapel
            JOIN tb_kelas k ON k.id = p.id_kelas
            WHERE p.id_guru = ? AND p.tahun_ajaran = ? AND p.semester = ? AND m.is_tampil_rapor = 1
        ", [$id_guru, $id_tahun, $id_guru, $tahun_aktif ? $tahun_aktif['nama_tahun'] : '', $tahun_aktif ? $tahun_aktif['semester'] : ''])->getResultArray();

        return view('guru/nilai/index', ['jadwal' => $jadwal]);
    }

    public function input($id_kelas, $id_mapel)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_guru = session()->get('id');
        $tahun_aktif = get_tahun_aktif();

        // Verify if guru teaches this class and subject
        $cek = $db->query("SELECT id FROM tb_jadwal_mengajar WHERE id_guru = ? AND FIND_IN_SET(?, id_kelas) AND FIND_IN_SET(?, id_mapel)", [$id_guru, $id_kelas, $id_mapel])->getRowArray();
        
        $cek_tugas = false;
        if (!$cek && $tahun_aktif) {
            $cek_tugas = $db->query("SELECT id FROM tb_penugasan_ujian WHERE id_guru = ? AND id_kelas = ? AND id_mapel = ? AND tahun_ajaran = ? AND semester = ?", [$id_guru, $id_kelas, $id_mapel, $tahun_aktif['nama_tahun'], $tahun_aktif['semester']])->getRowArray();
        }

        if (!$cek && !$cek_tugas) {
            return redirect()->to('/guru/nilai')->with('error', 'Akses ditolak.');
        }

        $kelas = $db->table('tb_kelas')->where('id', $id_kelas)->get()->getRowArray();
        $mapel = $db->table('tb_mata_pelajaran')->where('id', $id_mapel)->get()->getRowArray();

        // Get Siswa in this class
        $siswa = $db->query("SELECT id, nis, nama FROM tb_siswa WHERE id_kelas = ? ORDER BY nama ASC", [$id_kelas])->getResultArray();

        $tahun_aktif = get_tahun_aktif();
        $semester = $this->request->getGet('semester') ?? ($tahun_aktif ? $tahun_aktif['semester'] : 'Ganjil');
        $tahun_ajaran = $this->request->getGet('tahun_ajaran') ?? ($tahun_aktif ? $tahun_aktif['nama_tahun'] : date('Y') . '/' . (date('Y')+1));

        // Get existing Nilai
        $nilaiModel = new \App\Models\NilaiSiswaModel();
        $existingNilai = $nilaiModel->getNilaiSiswa($id_kelas, $id_mapel, $id_guru, $tahun_ajaran, $semester);

        // Reformat existing nilai for easier mapping in view
        $nilaiData = [];
        foreach ($existingNilai as $n) {
            $nilaiData[$n['id_siswa']][$n['jenis_nilai']] = [
                'id' => $n['id'],
                'nilai' => $n['nilai']
            ];
        }



        $data = [
            'id_kelas' => $id_kelas,
            'id_mapel' => $id_mapel,
            'kelas' => $kelas,
            'mapel' => $mapel,
            'siswa' => $siswa,
            'nilaiData' => $nilaiData,
            'semester' => $semester,
            'tahun_ajaran' => $tahun_ajaran,
            'jenis_penilaian' => ['Kuis', 'UAS']
        ];

        return view('guru/nilai/input_nilai', $data);
    }

    public function save()
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $id_kelas = $this->request->getPost('id_kelas');
        $id_mapel = $this->request->getPost('id_mapel');
        $semester = $this->request->getPost('semester');
        $tahun_ajaran = $this->request->getPost('tahun_ajaran');
        $nilai_input = $this->request->getPost('nilai'); // Array: nilai[id_siswa][jenis_nilai]
        
        $id_guru = session()->get('id');
        $nilaiModel = new \App\Models\NilaiSiswaModel();

        if ($nilai_input && is_array($nilai_input)) {
            foreach ($nilai_input as $id_siswa => $jenis) {
                foreach ($jenis as $jenis_nilai => $val) {
                    if ($val !== '') { // Only process if not empty
                        // Check if already exists
                        $existing = $nilaiModel->where([
                            'id_siswa' => $id_siswa,
                            'id_kelas' => $id_kelas,
                            'id_mapel' => $id_mapel,
                            'id_guru' => $id_guru,
                            'jenis_nilai' => $jenis_nilai,
                            'semester' => $semester,
                            'tahun_ajaran' => $tahun_ajaran
                        ])->first();

                        $data = [
                            'id_siswa' => $id_siswa,
                            'id_kelas' => $id_kelas,
                            'id_mapel' => $id_mapel,
                            'id_guru' => $id_guru,
                            'jenis_nilai' => $jenis_nilai,
                            'nilai' => $val,
                            'semester' => $semester,
                            'tahun_ajaran' => $tahun_ajaran
                        ];

                        if ($existing) {
                            $nilaiModel->update($existing['id'], $data);
                        } else {
                            $nilaiModel->insert($data);
                        }
                    }
                }
            }
        }

        return redirect()->to("/guru/nilai/input/{$id_kelas}/{$id_mapel}")->with('success', 'Data nilai berhasil disimpan.');
    }
}
