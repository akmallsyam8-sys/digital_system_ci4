<?php

namespace App\Controllers\Admin;

use App\Models\PengawasModel;
use CodeIgniter\HTTP\ResponseInterface;

class DataPengawas extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        return view('admin/data_pengawas');
    }

    public function data(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $pengawasModel = new PengawasModel();
        $keyword = trim((string) $this->request->getGet('keyword'));

        if ($keyword !== '') {
            $pengawasModel->like('nama', $keyword)
                          ->orLike('username', $keyword);
        }

        $rows = $pengawasModel->findAll();

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $pengawasModel = new PengawasModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $username = trim((string) $this->request->getPost('username'));
        $nama = trim((string) $this->request->getPost('nama'));
        $password = trim((string) $this->request->getPost('password'));

        if ($username === '' || $nama === '') {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Username dan Nama wajib diisi.',
            ]);
        }

        $data = [
            'username' => $username,
            'nama' => $nama,
        ];

        if ($password !== '') {
            $data['password'] = $password;
        }

        // Cek username unik
        $existing = $pengawasModel->where('username', $username)->first();
        if ($existing && $existing['id'] != $id) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Username sudah digunakan oleh akun lain.',
            ]);
        }

        if ($id > 0) {
            $pengawasModel->update($id, $data);
        } else {
            if ($password === '') {
                return $this->response->setJSON([
                    'ok' => false,
                    'message' => 'Password wajib diisi untuk akun baru.',
                ]);
            }
            $pengawasModel->insert($data);
        }

        return $this->response->setJSON(['ok' => true]);
    }

    public function delete(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $pengawasModel = new PengawasModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID pengawas tidak valid.',
            ]);
        }

        $pengawasModel->delete($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }
}
