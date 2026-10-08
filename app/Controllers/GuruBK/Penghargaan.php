<?php

namespace App\Controllers\GuruBK;

use App\Controllers\BaseController;

class Penghargaan extends \App\Controllers\GuruBK
{
    public function input()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $db = \Config\Database::connect();
        
        $siswa = $db->table('tb_siswa')
                    ->select('tb_siswa.id, tb_siswa.nis, tb_siswa.nama, tb_kelas.nama_kelas')
                    ->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left')
                    ->orderBy('tb_kelas.nama_kelas', 'ASC')
                    ->orderBy('tb_siswa.nama', 'ASC')
                    ->get()->getResultArray();
                    
        $kategori = $db->table('tb_kategori_penghargaan')->orderBy('nama_penghargaan', 'ASC')->get()->getResultArray();
        
        $penghargaanModel = new \App\Models\PenghargaanSiswaModel();
        
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 1;
        
        $data = [
            'siswa' => $siswa,
            'kategori' => $kategori,
            'riwayat' => $penghargaanModel->getPenghargaanWithDetails(null, $id_tahun_ajaran)
        ];
        
        return view('gurubk/penghargaan/input', $data);
    }
    
    public function save()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $penghargaanModel = new \App\Models\PenghargaanSiswaModel();
        
        // Ambil tahun ajaran aktif
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 0;
        
        $data = [
            'id_siswa' => $this->request->getPost('id_siswa'),
            'id_kategori_penghargaan' => $this->request->getPost('id_kategori'),
            'id_tahun_ajaran' => $id_tahun_ajaran,
            'tanggal' => $this->request->getPost('tanggal') ?: date('Y-m-d'),
            'keterangan' => $this->request->getPost('keterangan')
        ];
        
        $penghargaanModel->insert($data);
        return redirect()->to('/gurubk/penghargaan/input')->with('success', 'Penghargaan berhasil disimpan.');
    }
    
    public function deletePenghargaan()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $penghargaanModel = new \App\Models\PenghargaanSiswaModel();
        $id = $this->request->getPost('id');
        
        if ($id) {
            $penghargaanModel->delete($id);
            return redirect()->to('/gurubk/penghargaan/input')->with('success', 'Data penghargaan berhasil dihapus.');
        }
        
        return redirect()->to('/gurubk/penghargaan/input');
    }
    public function index()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $penghargaanModel = new \App\Models\PenghargaanSiswaModel();
        
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 1;
        
        $data = [
            'penghargaan' => $penghargaanModel->getPenghargaanWithDetails(null, $id_tahun_ajaran)
        ];
        
        return view('gurubk/penghargaan/index', $data);
    }
    
    public function kategori()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $kategoriModel = new \App\Models\KategoriPenghargaanModel();
        
        $data = [
            'kategori' => $kategoriModel->findAll()
        ];
        
        return view('gurubk/penghargaan/kategori', $data);
    }
    
    public function kategoriSave()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $kategoriModel = new \App\Models\KategoriPenghargaanModel();
        $id = $this->request->getPost('id');
        
        $data = [
            'nama_penghargaan' => $this->request->getPost('nama_penghargaan'),
            'poin'             => $this->request->getPost('poin')
        ];
        
        if ($id) {
            $kategoriModel->update($id, $data);
            $msg = 'Kategori penghargaan berhasil diperbarui.';
        } else {
            $kategoriModel->insert($data);
            $msg = 'Kategori penghargaan berhasil ditambahkan.';
        }
        
        return redirect()->to('/gurubk/penghargaan/kategori')->with('success', $msg);
    }
    
    public function kategoriDelete()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $kategoriModel = new \App\Models\KategoriPenghargaanModel();
        $id = $this->request->getPost('id');
        
        if ($id) {
            $kategoriModel->delete($id);
            return redirect()->to('/gurubk/penghargaan/kategori')->with('success', 'Kategori penghargaan berhasil dihapus.');
        }
        
        return redirect()->to('/gurubk/penghargaan/kategori');
    }
}
