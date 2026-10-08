<?php

namespace App\Controllers\Admin;

use App\Models\BukuModel;
use App\Models\KategoriModel;
use CodeIgniter\HTTP\ResponseInterface;

class Buku extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        return view('admin/buku');
    }

    public function data(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $bukuModel = new BukuModel();
        $keyword = trim((string) $this->request->getGet('keyword'));
        $kategori = (int) ($this->request->getGet('kategori') ?? 0);
        $tahun = trim((string) $this->request->getGet('tahun'));

        $rows = $bukuModel->getFiltered($keyword, $kategori, $tahun);

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function kategori(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $kategoriModel = new KategoriModel();
        $rows = $kategoriModel->getAll();

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function kategoriSave(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $kategoriModel = new KategoriModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $nama = trim((string) $this->request->getPost('nama_kategori'));

        if ($nama === '') {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Nama kategori wajib diisi.',
            ]);
        }

        if ($id > 0) {
            $kategoriModel->saveKategori($id, [
                'nama_kategori' => $nama,
            ]);
        } else {
            $kategoriModel->saveKategori(0, [
                'nama_kategori' => $nama,
            ]);
        }

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }

    public function kategoriDelete(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $kategoriModel = new KategoriModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID kategori tidak valid.',
            ]);
        }

        $count = $kategoriModel->countUsedByBuku($id);
        if ($count > 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Kategori tidak bisa dihapus karena masih digunakan oleh buku.',
            ]);
        }

        $kategoriModel->deleteById($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $bukuModel = new BukuModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $judul = trim((string) $this->request->getPost('judul'));
        $penulis = trim((string) $this->request->getPost('penulis'));
        $tahun = trim((string) $this->request->getPost('tahun'));
        $kategori = (int) ($this->request->getPost('kategori_id') ?? 0);

        if ($judul === '' || $kategori <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Judul dan kategori wajib diisi.',
            ]);
        }

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && $file->getSize() > 2 * 1024 * 1024) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Ukuran cover maksimal 2MB.',
            ]);
        }

        $gambarBaru = $this->handleBukuUpload();

        if ($id > 0) {
            $old = $bukuModel->select('gambar')->find($id);

            $data = [
                'judul' => $judul,
                'penulis' => $penulis,
                'tahun' => $tahun,
                'kategori_id' => $kategori,
            ];

            if ($gambarBaru !== '') {
                $data['gambar'] = $gambarBaru;
                if (!empty($old['gambar'])) {
                    $oldPath = FCPATH . 'uploads/buku/' . $old['gambar'];
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }

            $bukuModel->saveBuku($id, $data);
        } else {
            $bukuModel->saveBuku(0, [
                'judul' => $judul,
                'penulis' => $penulis,
                'tahun' => $tahun,
                'kategori_id' => $kategori,
                'gambar' => $gambarBaru,
            ]);
        }

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }

    public function delete(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $bukuModel = new BukuModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID buku tidak valid.',
            ]);
        }

        $old = $bukuModel->select('gambar')->find($id);
        if (!empty($old['gambar'])) {
            $oldPath = FCPATH . 'uploads/buku/' . $old['gambar'];
            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }

        $bukuModel->deleteById($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }
}
