<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class Mapel extends \App\Controllers\Admin {
    public function index() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $mapel = $db->query("SELECT m.*, b.nama_bidang FROM tb_mata_pelajaran m LEFT JOIN tb_bidang_ilmu b ON m.id_bidang_ilmu = b.id")->getResultArray();
        $bidang = $db->query("SELECT * FROM tb_bidang_ilmu")->getResultArray();
        return view('admin/mapel', ['mapel' => $mapel, 'bidang' => $bidang]);
    }
    public function save() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        $kode = $this->request->getPost('kode_mapel');
        $nama = $this->request->getPost('nama_mapel');
        $nama_arab = $this->request->getPost('nama_mapel_arab');
        $kkm = $this->request->getPost('kkm');
        $id_bidang_ilmu = $this->request->getPost('id_bidang_ilmu') ?: null;
        $is_tampil_rapor = $this->request->getPost('is_tampil_rapor') ? 1 : 0;
        
        if ($id) {
            $db->table('tb_mata_pelajaran')->where('id', $id)->update(['kode_mapel'=>$kode, 'nama_mapel'=>$nama, 'nama_mapel_arab'=>$nama_arab, 'kkm'=>$kkm, 'is_tampil_rapor'=>$is_tampil_rapor, 'id_bidang_ilmu'=>$id_bidang_ilmu]);
        } else {
            $db->table('tb_mata_pelajaran')->insert(['kode_mapel'=>$kode, 'nama_mapel'=>$nama, 'nama_mapel_arab'=>$nama_arab, 'kkm'=>$kkm, 'is_tampil_rapor'=>$is_tampil_rapor, 'id_bidang_ilmu'=>$id_bidang_ilmu]);
        }
        return redirect()->to('/admin/mapel')->with('success', 'Mapel tersimpan.');
    }
    public function delete() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        if ($id) $db->table('tb_mata_pelajaran')->where('id', $id)->delete();
        return redirect()->to('/admin/mapel');
    }
}
