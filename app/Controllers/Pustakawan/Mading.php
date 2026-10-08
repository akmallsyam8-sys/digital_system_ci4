<?php

namespace App\Controllers\Pustakawan;

use App\Models\MadingModel;
use CodeIgniter\HTTP\ResponseInterface;

class Mading extends \App\Controllers\BaseController
{
    private function requirePustakawan()
    {
        if (session('role') !== 'pustakawan') {
            return redirect()->to(base_url('login'));
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->requirePustakawan()) {
            return $redirect;
        }

        return view('pustakawan/mading');
    }

    public function data(): ResponseInterface
    {
        if ($redirect = $this->requirePustakawan()) {
            return $redirect;
        }

        $madingModel = new MadingModel();
        $keyword = trim((string) $this->request->getGet('keyword'));
        $status = trim((string) $this->request->getGet('status'));

        $rows = $madingModel->getFiltered($keyword, $status);

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requirePustakawan()) {
            return $redirect;
        }

        $madingModel = new MadingModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $judul = trim((string) $this->request->getPost('judul'));
        $status = trim((string) $this->request->getPost('status')) ?: 'aktif';

        if ($judul === '') {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Judul wajib diisi.',
            ]);
        }

        $gambarBaru = $this->handleMadingUpload();
        if (is_array($gambarBaru) && isset($gambarBaru['error'])) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => $gambarBaru['error'],
            ]);
        }

        if ($id > 0) {
            $old = $madingModel->find($id);
            if (!$old) {
                return $this->response->setJSON([
                    'ok' => false,
                    'message' => 'Data tidak ditemukan.',
                ]);
            }

            $data = [
                'judul' => $judul,
                'status' => $status,
            ];

            if (!empty($gambarBaru)) {
                $data['gambar'] = $gambarBaru;
                if (!empty($old['gambar'])) {
                    $oldPath = FCPATH . 'uploads/mading/' . $old['gambar'];
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }

            $madingModel->saveMading($id, $data);
        } else {
            $madingModel->saveMading(0, [
                'judul' => $judul,
                'gambar' => $gambarBaru ?: null,
                'status' => $status,
            ]);
        }

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }

    public function delete(): ResponseInterface
    {
        if ($redirect = $this->requirePustakawan()) {
            return $redirect;
        }

        $madingModel = new MadingModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID tidak valid.',
            ]);
        }

        $old = $madingModel->find($id);
        if ($old && !empty($old['gambar'])) {
            $oldPath = FCPATH . 'uploads/mading/' . $old['gambar'];
            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }

        $madingModel->deleteById($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }
}
