<?php

namespace App\Controllers\Admin;

use App\Models\PendidikanModel;
use CodeIgniter\HTTP\ResponseInterface;

class Pendidikan extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        return view('admin/data_pendidikan');
    }

    public function data(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $model = new PendidikanModel();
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

        $model = new PendidikanModel();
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

        $model->savePendidikan($id, $data);

        return $this->response->setJSON(['ok' => true]);
    }

    public function delete(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $model = new PendidikanModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID pendidikan tidak valid.',
            ]);
        }

        $model->deleteById($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }
}
