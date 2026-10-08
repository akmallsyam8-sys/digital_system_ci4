<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class PenugasanUjian extends \App\Controllers\Admin {
    public function index() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $model = new \App\Models\PenugasanUjianModel();
        
        $tahun_aktif = get_tahun_aktif();
        if (!$tahun_aktif) {
            return redirect()->back()->with('error', 'Tidak ada Tahun Ajaran aktif.');
        }

        $penugasan = $model->getPenugasan();
        $guru = $db->query("SELECT id, nama FROM tb_guru")->getResultArray();
        $mapel = $db->query("SELECT id, nama_mapel FROM tb_mata_pelajaran")->getResultArray();
        $kelas = $db->query("SELECT id, nama_kelas, id_program FROM tb_kelas")->getResultArray();

        return view('admin/penugasan_ujian', [
            'penugasan' => $penugasan,
            'guru' => $guru,
            'mapel' => $mapel,
            'kelas' => $kelas,
            'tahun_aktif' => $tahun_aktif
        ]);
    }

    public function save() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $model = new \App\Models\PenugasanUjianModel();
        $id = $this->request->getPost('id');
        $tahun_aktif = get_tahun_aktif();

        $data = [
            'id_guru' => $this->request->getPost('id_guru'),
            'id_kelas' => $this->request->getPost('id_kelas'),
            'id_mapel' => $this->request->getPost('id_mapel'),
            'tahun_ajaran' => $tahun_aktif['nama_tahun'],
            'semester' => $tahun_aktif['semester']
        ];
        
        if ($id) { 
            $model->update($id, $data); 
        } else { 
            $model->insert($data); 
        }
        
        return redirect()->to('/admin/penugasanujian')->with('success', 'Penugasan Ujian berhasil disimpan.');
    }

    public function delete() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $model = new \App\Models\PenugasanUjianModel();
        $id = $this->request->getPost('id');
        if ($id) {
            $model->delete($id);
        }
        return redirect()->to('/admin/penugasanujian')->with('success', 'Penugasan Ujian berhasil dihapus.');
    }
}
