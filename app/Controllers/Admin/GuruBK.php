<?php

namespace App\Controllers\Admin;

use App\Models\GuruBKModel;
use CodeIgniter\HTTP\ResponseInterface;

class GuruBK extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        return view('admin/gurubk');
    }

    public function data(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $model = new GuruBKModel();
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

        $model = new GuruBKModel();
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
            $data['password'] = $password;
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

        $model = new GuruBKModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID Guru BK tidak valid.',
            ]);
        }

        $model->delete($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }
}
