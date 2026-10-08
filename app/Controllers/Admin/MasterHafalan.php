<?php

namespace App\Controllers\Admin;

class MasterHafalan extends \App\Controllers\Admin
{
    public function jenis()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $programs = $db->table('tb_program')->orderBy('nama_program', 'ASC')->get()->getResultArray();

        $data = [
            'title' => 'Master Jenis Hafalan',
            'programs' => $programs
        ];

        return view('admin/master_hafalan/jenis', $data);
    }

    public function bagian()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $programs = $db->table('tb_program')->orderBy('nama_program', 'ASC')->get()->getResultArray();
        $kelas = $db->table('tb_kelas')->orderBy('nama_kelas', 'ASC')->get()->getResultArray();

        $data = [
            'title' => 'Pengaturan Hafalan',
            'programs' => $programs,
            'kelas' => $kelas
        ];

        return view('admin/master_hafalan/bagian', $data);
    }

    // --- CRUD JENIS HAFALAN ---
    public function dataJenis()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $this->response->setJSON(['data' => []]);
        }

        $db = \Config\Database::connect();
        $rows = $db->table('tb_jenis_hafalan')->orderBy('id', 'ASC')->get()->getResultArray();
        return $this->response->setJSON(['data' => $rows]);
    }

    public function saveJenis()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Sesi berakhir']);
        }

        $id = $this->request->getPost('id');
        $nama_jenis = $this->request->getPost('nama_jenis');
        $satuan_besar = $this->request->getPost('satuan_besar') ?: 'Juz';
        $satuan_kecil = $this->request->getPost('satuan_kecil');

        $db = \Config\Database::connect();
        $data = [
            'nama_jenis' => $nama_jenis,
            'satuan_besar' => $satuan_besar,
            'satuan_kecil' => $satuan_kecil
        ];

        if ($id) {
            $data['updated_at'] = date('Y-m-d H:i:s');
            $db->table('tb_jenis_hafalan')->where('id', $id)->update($data);
            $msg = 'Jenis Hafalan berhasil diupdate';
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
            $db->table('tb_jenis_hafalan')->insert($data);
            $msg = 'Jenis Hafalan berhasil ditambahkan';
        }

        return $this->response->setJSON(['ok' => true, 'message' => $msg]);
    }

    public function deleteJenis()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Sesi berakhir']);
        }
        $id = $this->request->getPost('id');
        $db = \Config\Database::connect();
        
        // Cek apakah ada bagian di jenis ini
        $count = $db->table('tb_master_bagian')->where('id_jenis', $id)->countAllResults();
        if ($count > 0) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Tidak bisa dihapus, ada data bagian di jenis hafalan ini.']);
        }
        
        $db->table('tb_jenis_hafalan')->where('id', $id)->delete();
        return $this->response->setJSON(['ok' => true, 'message' => 'Data berhasil dihapus']);
    }


    // --- CRUD BAGIAN HAFALAN ---
    public function dataBagian()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $this->response->setJSON(['data' => []]);
        }

        $id_jenis = $this->request->getGet('id_jenis');
        if (!$id_jenis) return $this->response->setJSON(['data' => []]);

        $db = \Config\Database::connect();
        $rows = $db->table('tb_master_bagian')
                   ->where('id_jenis', $id_jenis)
                   ->orderBy('urutan', 'ASC')
                   ->get()->getResultArray();

        return $this->response->setJSON(['data' => $rows]);
    }

    public function saveBagian()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Sesi berakhir']);
        }

        $id = $this->request->getPost('id');
        $id_jenis = $this->request->getPost('id_jenis');
        $urutan = (int) $this->request->getPost('urutan');
        $nama_bagian = $this->request->getPost('nama_bagian');
        $total_satuan_kecil = (int) $this->request->getPost('total_satuan_kecil');

        if (empty($nama_bagian)) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Nama Bagian harus diisi']);
        }

        $db = \Config\Database::connect();
        $data = [
            'id_jenis' => $id_jenis,
            'urutan' => $urutan,
            'nama_bagian' => $nama_bagian,
            'total_satuan_kecil' => $total_satuan_kecil
        ];

        if ($id) {
            $db->table('tb_master_bagian')->where('id', $id)->update($data);
            $msg = 'Bagian berhasil diupdate';
        } else {
            $db->table('tb_master_bagian')->insert($data);
            $msg = 'Bagian berhasil ditambahkan';
        }

        return $this->response->setJSON(['ok' => true, 'message' => $msg]);
    }

    public function deleteBagian()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Sesi berakhir']);
        }
        $id = $this->request->getPost('id');
        $db = \Config\Database::connect();
        
        $db->table('tb_master_bagian')->where('id', $id)->delete();
        return $this->response->setJSON(['ok' => true, 'message' => 'Bagian berhasil dihapus']);
    }
    // --- CRUD PROGRAM HAFALAN (MAPPING) ---
    public function dataProgramHafalan()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $this->response->setJSON(['data' => []]);
        }

        $id_program = $this->request->getGet('id_program');
        if (!$id_program) return $this->response->setJSON(['data' => []]);

        $db = \Config\Database::connect();
        $rows = $db->table('tb_program_hafalan')
                   ->select('tb_program_hafalan.*, tb_jenis_hafalan.nama_jenis, tb_kelas.nama_kelas')
                   ->join('tb_jenis_hafalan', 'tb_jenis_hafalan.id = tb_program_hafalan.id_jenis')
                   ->join('tb_kelas', 'tb_kelas.id = tb_program_hafalan.id_kelas', 'left')
                   ->where('tb_program_hafalan.id_program', $id_program)
                   ->orderBy('tb_jenis_hafalan.nama_jenis', 'ASC')
                   ->get()->getResultArray();

        return $this->response->setJSON(['data' => $rows]);
    }

    public function saveProgramHafalan()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Sesi berakhir']);
        }

        $id_program = $this->request->getPost('id_program');
        $id_jenis = $this->request->getPost('id_jenis');
        $id_kelas = (int) $this->request->getPost('id_kelas');

        if (!$id_program || !$id_jenis) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Data tidak lengkap']);
        }

        $db = \Config\Database::connect();
        
        // Cek duplikasi
        $exists = $db->table('tb_program_hafalan')
                     ->where('id_program', $id_program)
                     ->where('id_jenis', $id_jenis)
                     ->where('id_kelas', $id_kelas)
                     ->countAllResults();
                     
        if ($exists > 0) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Jenis hafalan sudah ditambahkan ke target tersebut']);
        }

        $data = [
            'id_program' => $id_program,
            'id_kelas' => $id_kelas,
            'id_jenis' => $id_jenis,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $db->table('tb_program_hafalan')->insert($data);
        return $this->response->setJSON(['ok' => true, 'message' => 'Berhasil ditambahkan']);
    }

    public function deleteProgramHafalan()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Sesi berakhir']);
        }
        $id = $this->request->getPost('id');
        $db = \Config\Database::connect();
        
        $db->table('tb_program_hafalan')->where('id', $id)->delete();
        return $this->response->setJSON(['ok' => true, 'message' => 'Berhasil dihapus']);
    }
}
