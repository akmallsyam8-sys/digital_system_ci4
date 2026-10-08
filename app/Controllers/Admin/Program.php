<?php

namespace App\Controllers\Admin;

use App\Models\ProgramModel;
use CodeIgniter\HTTP\ResponseInterface;

class Program extends \App\Controllers\Admin
{
    protected function requireAdminOrPendidikan()
    {
        $role = session()->get('role');
        if (!session()->get('login') || !in_array($role, ['admin', 'pendidikan'])) {
            return redirect()->to(base_url('login'));
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $redirect;
        }

        return view('admin/program');
    }

    public function data(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $redirect;
        }

        $programModel = new ProgramModel();
        $keyword = trim((string) $this->request->getGet('keyword'));

        $rows = $programModel->getFiltered($keyword);

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $redirect;
        }

        $programModel = new ProgramModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $nama_program = trim((string) $this->request->getPost('nama_program'));

        if ($nama_program === '') {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Nama program wajib diisi.',
            ]);
        }

        $data = [
            'nama_program' => $nama_program,
        ];

        $programModel->saveProgram($id, $data);

        return $this->response->setJSON(['ok' => true]);
    }

    public function delete(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPendidikan()) {
            return $redirect;
        }

        $programModel = new ProgramModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID program tidak valid.',
            ]);
        }

        // Cek jika masih dipakai oleh siswa
        $db = \Config\Database::connect();
        $count = $db->table('tb_siswa')->where('id_program', $id)->countAllResults();
        if ($count > 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Gagal menghapus: Program masih digunakan oleh ' . $count . ' siswa.',
            ]);
        }

        $programModel->deleteById($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }
}
