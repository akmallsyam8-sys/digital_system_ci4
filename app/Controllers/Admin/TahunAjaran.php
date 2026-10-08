<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;

class TahunAjaran extends \App\Controllers\Admin {
    public function index() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $tahun = $db->table('tb_tahun_ajaran')->orderBy('id', 'DESC')->get()->getResultArray();
        return view('admin/tahun_ajaran', ['tahun' => $tahun]);
    }
    public function save() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        $nama_tahun = $this->request->getPost('nama_tahun');
        $semester = $this->request->getPost('semester');
        $tanggal_mulai = $this->request->getPost('tanggal_mulai') ?: null;
        $tanggal_selesai = $this->request->getPost('tanggal_selesai') ?: null;
        
        $data = [
            'nama_tahun' => $nama_tahun, 
            'semester' => $semester,
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai
        ];
        
        if ($id) {
            $db->table('tb_tahun_ajaran')->where('id', $id)->update($data);
        } else {
            $data['is_active'] = 0;
            $db->table('tb_tahun_ajaran')->insert($data);
        }
        return redirect()->to('/admin/tahunajaran')->with('success', 'Data tahun ajaran berhasil disimpan.');
    }
    public function delete() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        if ($id) {
            // Cek kalau aktif tidak bisa dihapus
            $cek = $db->table('tb_tahun_ajaran')->where('id', $id)->get()->getRowArray();
            if($cek && $cek['is_active'] == 1) {
                return redirect()->to('/admin/tahunajaran')->with('error', 'Tahun ajaran aktif tidak dapat dihapus.');
            }
            $db->table('tb_tahun_ajaran')->where('id', $id)->delete();
        }
        return redirect()->to('/admin/tahunajaran');
    }
    public function set_active() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        log_message('error', 'Set active dipanggil dengan ID: ' . $id);
        if ($id) {
            // Gunakan raw query untuk menghindari proteksi update massal CI4
            $db->query("UPDATE tb_tahun_ajaran SET is_active = 0");
            $db->query("UPDATE tb_tahun_ajaran SET is_active = 1 WHERE id = ?", [$id]);
            log_message('error', 'Update dijalankan untuk ID: ' . $id);
        } else {
            log_message('error', 'ID KOSONG!');
        }
        return redirect()->to('/admin/tahunajaran')->with('success', 'Tahun ajaran aktif berhasil diubah.');
    }
}
