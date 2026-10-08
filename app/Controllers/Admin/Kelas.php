<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Kelas extends \App\Controllers\Admin {
    public function index() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        // Join with tb_guru to get wali kelas name and tb_program
        $kelas = $db->query("SELECT k.*, g.nama as nama_wali, p.nama_program FROM tb_kelas k LEFT JOIN tb_guru g ON k.id_wali_kelas = g.id LEFT JOIN tb_program p ON k.id_program = p.id")->getResultArray();
        $guru = $db->query("SELECT id, nama FROM tb_guru")->getResultArray();
        $program = $db->query("SELECT id, nama_program FROM tb_program")->getResultArray();
        return view('admin/kelas', ['kelas' => $kelas, 'guru' => $guru, 'program' => $program]);
    }
    public function save() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        $tingkat = $this->request->getPost('tingkat');
        $nama_kelas = $this->request->getPost('nama_kelas');
        $id_wali_kelas = $this->request->getPost('id_wali_kelas') ?: null;
        $id_program = $this->request->getPost('id_program') ?: null;
        
        if ($id) {
            $db->table('tb_kelas')->where('id', $id)->update(['tingkat'=>$tingkat, 'nama_kelas'=>$nama_kelas, 'id_wali_kelas'=>$id_wali_kelas, 'id_program' => $id_program]);
        } else {
            $db->table('tb_kelas')->insert(['tingkat'=>$tingkat, 'nama_kelas'=>$nama_kelas, 'id_wali_kelas'=>$id_wali_kelas, 'id_program' => $id_program]);
        }
        return redirect()->to('/admin/kelas')->with('success', 'Data kelas berhasil disimpan.');
    }
    public function delete() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        if ($id) {
            $db->table('tb_kelas')->where('id', $id)->delete();
        }
        return redirect()->to('/admin/kelas');
    }
}
