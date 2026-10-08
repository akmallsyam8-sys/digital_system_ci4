<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class UjianKhusus extends \App\Controllers\Admin {
    public function index() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();
        $ujian = $db->query("SELECT * FROM tb_master_ujian_khusus")->getResultArray();
        return view('admin/ujian_khusus/master', ['ujian' => $ujian]);
    }

    public function save_master() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $model = new \App\Models\MasterUjianKhususModel();
        $id = $this->request->getPost('id');
        $data = [
            'nama_ujian' => $this->request->getPost('nama_ujian'),
            'nama_ujian_arab' => $this->request->getPost('nama_ujian_arab'),
            'kategori_ujian' => $this->request->getPost('kategori_ujian'),
            'kkm' => $this->request->getPost('kkm') ?: 75
        ];
        if ($id) $model->update($id, $data);
        else $model->insert($data);
        return redirect()->to('/admin/ujian_khusus')->with('success', 'Master Ujian disimpan.');
    }

    public function delete_master() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $id = $this->request->getPost('id');
        if ($id) {
            $db = \Config\Database::connect();
            $db->table('tb_master_ujian_khusus')->where('id', $id)->delete();
        }
        return redirect()->to('/admin/ujian_khusus');
    }

    public function jadwal() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $db = \Config\Database::connect();
        
        helper('tahun');
        $tahun_aktif = get_tahun_aktif();
        $id_tahun = $tahun_aktif ? $tahun_aktif['id'] : 0;

        $jadwal = $db->query("
            SELECT j.id_kelas, j.id_ujian, k.nama_kelas, u.nama_ujian, u.kategori_ujian, GROUP_CONCAT(g.nama SEPARATOR ', ') as nama_guru
            FROM tb_jadwal_ujian_khusus j
            JOIN tb_kelas k ON j.id_kelas = k.id
            JOIN tb_master_ujian_khusus u ON j.id_ujian = u.id
            JOIN tb_guru g ON j.id_guru = g.id
            WHERE j.id_tahun_ajaran = ?
            GROUP BY j.id_kelas, j.id_ujian
            ORDER BY k.nama_kelas ASC
        ", [$id_tahun])->getResultArray();

        $kelas = $db->query("SELECT * FROM tb_kelas")->getResultArray();
        $ujian = $db->query("SELECT * FROM tb_master_ujian_khusus")->getResultArray();
        $guru = $db->query("SELECT * FROM tb_guru")->getResultArray();

        return view('admin/ujian_khusus/jadwal', [
            'jadwal' => $jadwal,
            'kelas' => $kelas,
            'ujian' => $ujian,
            'guru' => $guru,
            'tahun_aktif' => $tahun_aktif
        ]);
    }

    public function save_jadwal() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $model = new \App\Models\JadwalUjianKhususModel();
        
        helper('tahun');
        $tahun_aktif = get_tahun_aktif();
        $id_tahun = $tahun_aktif ? $tahun_aktif['id'] : 0;

        $id_kelas = $this->request->getPost('id_kelas');
        $id_ujian = $this->request->getPost('id_ujian');
        $id_gurus = $this->request->getPost('id_guru'); // Array from checkboxes

        if (!empty($id_kelas) && !empty($id_ujian) && !empty($id_gurus) && is_array($id_gurus)) {
            // Option to delete existing plotting for this class+exam to prevent duplicates
            $db = \Config\Database::connect();
            $db->table('tb_jadwal_ujian_khusus')->where([
                'id_kelas' => $id_kelas,
                'id_ujian' => $id_ujian,
                'id_tahun_ajaran' => $id_tahun
            ])->delete();

            foreach ($id_gurus as $guru) {
                $model->insert([
                    'id_kelas' => $id_kelas,
                    'id_ujian' => $id_ujian,
                    'id_guru' => $guru,
                    'id_tahun_ajaran' => $id_tahun
                ]);
            }
        }
        
        return redirect()->to('/admin/ujian_khusus/jadwal')->with('success', 'Plotting Ujian Khusus disimpan.');
    }

    public function delete_jadwal() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }
        $id_kelas = $this->request->getPost('id_kelas');
        $id_ujian = $this->request->getPost('id_ujian');
        if ($id_kelas && $id_ujian) {
            $db = \Config\Database::connect();
            $db->table('tb_jadwal_ujian_khusus')->where([
                'id_kelas' => $id_kelas,
                'id_ujian' => $id_ujian
            ])->delete();
        }
        return redirect()->to('/admin/ujian_khusus/jadwal');
    }
}
