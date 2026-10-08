<?php

namespace App\Controllers\Admin;

use App\Models\AdminModel;
use CodeIgniter\HTTP\ResponseInterface;

class DataAdmin extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        return view('admin/data_admin');
    }

    public function data(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $adminModel = new AdminModel();
        $keyword = trim((string) $this->request->getGet('keyword'));

        $rows = $adminModel->getFiltered($keyword);

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $adminModel = new AdminModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $username = trim((string) $this->request->getPost('username'));
        $nama = trim((string) $this->request->getPost('nama'));
        $password = trim((string) $this->request->getPost('password'));

        if ($username === '' || $nama === '' || $password === '') {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Username, Nama, dan Password wajib diisi.',
            ]);
        }

        $data = [
            'username' => $username,
            'nama' => $nama,
            'password' => $password,
        ];

        // Handle Upload Gambar
        $img = $this->request->getFile('gambar');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $newName = $img->getRandomName();
            $img->move('uploads/admin', $newName);
            $data['gambar'] = $newName;
        }

        $adminModel->saveAdmin($id, $data);

        return $this->response->setJSON(['ok' => true]);
    }

    public function delete(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $adminModel = new AdminModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID admin tidak valid.',
            ]);
        }

        $adminModel->deleteById($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }
}
