<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class Jadwal extends \App\Controllers\Admin {
    public function index() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        
        $tahun_aktif = get_tahun_aktif();
        $hari_aktif = $this->request->getGet('hari') ?? 'Senin';
        $program_aktif = $this->request->getGet('program') ?? '';

        $program = $db->query("SELECT id, nama_program FROM tb_program")->getResultArray();

        // If no program selected, default to the first one available
        if (empty($program_aktif) && count($program) > 0) {
            $program_aktif = $program[0]['id'];
        }

        if ($tahun_aktif && $program_aktif) {
            $jadwal = $db->query("
                SELECT j.*, g.nama as nama_guru, 
                       (SELECT GROUP_CONCAT(m.nama_mapel SEPARATOR ', ') FROM tb_mata_pelajaran m WHERE FIND_IN_SET(m.id, j.id_mapel)) as nama_mapel,
                       (SELECT GROUP_CONCAT(k.nama_kelas SEPARATOR ', ') FROM tb_kelas k WHERE FIND_IN_SET(k.id, j.id_kelas)) as nama_kelas
                FROM tb_jadwal_mengajar j
                JOIN tb_guru g ON j.id_guru = g.id
                WHERE j.id_tahun_ajaran = ? AND j.hari = ? 
                  AND EXISTS (SELECT 1 FROM tb_kelas k2 WHERE FIND_IN_SET(k2.id, j.id_kelas) AND k2.id_program = ?)
                ORDER BY j.jam_mulai ASC
            ", [$tahun_aktif['id'], $hari_aktif, $program_aktif])->getResultArray();
        } else {
            $jadwal = [];
        }
        
        $guru = $db->query("SELECT id, nama FROM tb_guru")->getResultArray();
        $mapel = $db->query("SELECT id, nama_mapel, kode_mapel FROM tb_mata_pelajaran")->getResultArray();
        $kelas = $db->query("SELECT id, nama_kelas, id_program FROM tb_kelas")->getResultArray();

        return view('admin/jadwal', [
            'jadwal' => $jadwal, 
            'guru' => $guru, 
            'mapel' => $mapel, 
            'kelas' => $kelas,
            'program' => $program,
            'tahun_aktif' => $tahun_aktif,
            'hari_aktif' => $hari_aktif,
            'program_aktif' => $program_aktif
        ]);
    }
    public function save() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        
        $tahun_aktif = get_tahun_aktif();
        if (!$tahun_aktif) {
            return redirect()->to('/admin/jadwal')->with('error', 'Tidak ada Tahun Ajaran aktif. Harap atur terlebih dahulu.');
        }

        $id_mapel_arr = $this->request->getPost('id_mapel') ?? [];
        $id_kelas_arr = $this->request->getPost('id_kelas') ?? [];

        if (!is_array($id_mapel_arr)) $id_mapel_arr = [$id_mapel_arr];
        if (!is_array($id_kelas_arr)) $id_kelas_arr = [$id_kelas_arr];

        $data = [
            'id_guru' => $this->request->getPost('id_guru'),
            'id_mapel' => implode(',', array_filter($id_mapel_arr)),
            'id_kelas' => implode(',', array_filter($id_kelas_arr)),
            'hari' => $this->request->getPost('hari'),
            'sesi_waktu' => $this->request->getPost('sesi_waktu'),
            'jam_mulai' => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'id_tahun_ajaran' => $tahun_aktif['id']
        ];
        
        if ($id) { 
            unset($data['id_tahun_ajaran']);
            $db->table('tb_jadwal_mengajar')->where('id', $id)->update($data); 
        } 
        else { 
            $db->table('tb_jadwal_mengajar')->insert($data); 
        }
        return redirect()->to('/admin/jadwal')->with('success', 'Jadwal berhasil disimpan.');
    }
    public function delete() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        if ($id) $db->table('tb_jadwal_mengajar')->where('id', $id)->delete();
        return redirect()->to('/admin/jadwal')->with('success', 'Jadwal berhasil dihapus.');
    }
}
