<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin;
use App\Models\AturanPeminjamanModel;

class AturanPeminjaman extends Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $aturanModel = new AturanPeminjamanModel();
        // Cek jika tabel kosong, set nilai default
        if ($aturanModel->countAllResults() == 0) {
            $aturanModel->insert([
                'batas_hari_pinjam' => 7,
                'denda_per_hari' => 1000
            ]);
        }

        $aturan = $aturanModel->getAturan();

        return view('admin/aturan_peminjaman', [
            'aturan' => $aturan
        ]);
    }

    public function save()
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $aturanModel = new AturanPeminjamanModel();
        
        $data = [
            'batas_hari_pinjam' => $this->request->getPost('batas_hari_pinjam'),
            'denda_per_hari' => $this->request->getPost('denda_per_hari')
        ];

        // Karena cuma butuh 1 row, ambil row pertama
        $aturan = $aturanModel->first();

        if ($aturan) {
            $aturanModel->update($aturan['id'], $data);
        } else {
            $aturanModel->insert($data);
        }

        return redirect()->back()->with('success', 'Aturan peminjaman berhasil diperbarui.');
    }
}
