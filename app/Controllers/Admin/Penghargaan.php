<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Penghargaan extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) { return $redirect; }

        $penghargaanModel = new \App\Models\PenghargaanSiswaModel();
        
        $data = [
            'penghargaan' => $penghargaanModel->getPenghargaanWithDetails()
        ];
        
        return view('admin/penghargaan/index', $data);
    }
    
    public function kategori()
    {
        if ($redirect = $this->requireAdmin()) { return $redirect; }

        $kategoriModel = new \App\Models\KategoriPenghargaanModel();
        
        $data = [
            'kategori' => $kategoriModel->findAll()
        ];
        
        return view('admin/penghargaan/kategori', $data);
    }
    
    public function kategoriSave()
    {
        if ($redirect = $this->requireAdmin()) { return $redirect; }

        $kategoriModel = new \App\Models\KategoriPenghargaanModel();
        $id = $this->request->getPost('id');
        
        $data = [
            'nama_penghargaan' => $this->request->getPost('nama_penghargaan'),
            'poin'             => $this->request->getPost('poin'),
            'keterangan'       => $this->request->getPost('keterangan')
        ];
        
        if ($id) {
            $kategoriModel->update($id, $data);
            $msg = 'Kategori penghargaan berhasil diperbarui.';
        } else {
            $kategoriModel->insert($data);
            $msg = 'Kategori penghargaan berhasil ditambahkan.';
        }
        
        return redirect()->to('/admin/penghargaan/kategori')->with('success', $msg);
    }
    
    public function kategoriDelete()
    {
        if ($redirect = $this->requireAdmin()) { return $redirect; }

        $kategoriModel = new \App\Models\KategoriPenghargaanModel();
        $id = $this->request->getPost('id');
        
        if ($id) {
            $kategoriModel->delete($id);
            return redirect()->to('/admin/penghargaan/kategori')->with('success', 'Kategori penghargaan berhasil dihapus.');
        }
        
        return redirect()->to('/admin/penghargaan/kategori');
    }
    
    public function deletePenghargaan()
    {
        if ($redirect = $this->requireAdmin()) { return $redirect; }

        $penghargaanModel = new \App\Models\PenghargaanSiswaModel();
        $id = $this->request->getPost('id');
        
        if ($id) {
            $penghargaanModel->delete($id);
            return redirect()->to('/admin/penghargaan')->with('success', 'Data penghargaan berhasil dihapus.');
        }
        
        return redirect()->to('/admin/penghargaan');
    }
}
