<?php

namespace App\Controllers\Admin;

use App\Models\PustakawanModel;
use CodeIgniter\HTTP\ResponseInterface;

class Pustakawan extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        return view('admin/pustakawan');
    }

    public function data(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $model = new PustakawanModel();
        $keyword = trim((string) $this->request->getGet('keyword'));

        $rows = $model->getFiltered($keyword);

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $model = new PustakawanModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $username = trim((string) $this->request->getPost('username'));
        $nama = trim((string) $this->request->getPost('nama'));
        $password = trim((string) $this->request->getPost('password'));

        if ($username === '' || $nama === '' || ($id === 0 && $password === '')) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Username, Nama, dan Password wajib diisi.',
            ]);
        }

        $data = [
            'username' => $username,
            'nama' => $nama,
        ];
        
        if ($password !== '') {
            $data['password'] = $password; // Password is plain text as per Admin/Siswa
        }

        if ($id > 0) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return $this->response->setJSON(['ok' => true]);
    }

    public function delete(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $model = new PustakawanModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID pustakawan tidak valid.',
            ]);
        }

        $model->delete($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }
}
