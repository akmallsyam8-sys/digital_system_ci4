<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Pelanggaran extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) { return $redirect; }

        $pelanggaranModel = new \App\Models\PelanggaranSiswaModel();
        
        $data = [
            'pelanggaran' => $pelanggaranModel->getPelanggaranLengkap()
        ];
        
        return view('admin/pelanggaran/index', $data);
    }
    
    public function kategori()
    {
        if ($redirect = $this->requireAdmin()) { return $redirect; }

        $kategoriModel = new \App\Models\KategoriPelanggaranModel();
        
        $data = [
            'kategori' => $kategoriModel->findAll()
        ];
        
        return view('admin/pelanggaran/kategori', $data);
    }
    
    public function kategoriSave()
    {
        if ($redirect = $this->requireAdmin()) { return $redirect; }

        $kategoriModel = new \App\Models\KategoriPelanggaranModel();
        $id = $this->request->getPost('id');
        
        $data = [
            'nama_pelanggaran' => $this->request->getPost('nama_pelanggaran'),
            'poin'             => $this->request->getPost('poin')
        ];
        
        if ($id) {
            $kategoriModel->update($id, $data);
            $msg = 'Kategori berhasil diperbarui.';
        } else {
            $kategoriModel->insert($data);
            $msg = 'Kategori berhasil ditambahkan.';
        }
        
        return redirect()->to('/admin/pelanggaran/kategori')->with('success', $msg);
    }
    
    public function kategoriDelete()
    {
        if ($redirect = $this->requireAdmin()) { return $redirect; }

        $kategoriModel = new \App\Models\KategoriPelanggaranModel();
        $id = $this->request->getPost('id');
        
        if ($id) {
            $kategoriModel->delete($id);
            return redirect()->to('/admin/pelanggaran/kategori')->with('success', 'Kategori berhasil dihapus.');
        }
        
        return redirect()->to('/admin/pelanggaran/kategori');
    }
    
    public function deletePelanggaran()
    {
        if ($redirect = $this->requireAdmin()) { return $redirect; }

        $pelanggaranModel = new \App\Models\PelanggaranSiswaModel();
        $id = $this->request->getPost('id');
        
        if ($id) {
            $pelanggaranModel->delete($id);
            return redirect()->to('/admin/pelanggaran')->with('success', 'Data pelanggaran berhasil dihapus.');
        }
        
        return redirect()->to('/admin/pelanggaran');
    }
}
