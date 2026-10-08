<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class BidangIlmu extends \App\Controllers\Admin {
    public function index() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $bidang = $db->query("SELECT * FROM tb_bidang_ilmu")->getResultArray();
        return view('admin/bidang_ilmu', ['bidang' => $bidang]);
    }

    public function save() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        $nama = $this->request->getPost('nama_bidang');
        
        if ($id) {
            $db->table('tb_bidang_ilmu')->where('id', $id)->update(['nama_bidang' => $nama]);
        } else {
            $db->table('tb_bidang_ilmu')->insert(['nama_bidang' => $nama]);
        }
        return redirect()->to('/admin/bidangilmu')->with('success', 'Bidang Ilmu tersimpan.');
    }

    public function delete() {
        if ($redirect = $this->requireAdminOrPendidikan()) { return $redirect; }

        $db = \Config\Database::connect();
        $id = $this->request->getPost('id');
        if ($id) {
            $db->table('tb_bidang_ilmu')->where('id', $id)->delete();
        }
        return redirect()->to('/admin/bidangilmu');
    }
}
