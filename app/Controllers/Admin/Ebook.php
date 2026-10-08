<?php

namespace App\Controllers\Admin;

use App\Models\EbookModel;
use App\Models\KategoriEbookModel;
use CodeIgniter\HTTP\ResponseInterface;

class Ebook extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        return view('admin/ebook');
    }

    public function data(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $ebookModel = new EbookModel();
        $keyword = trim((string) $this->request->getGet('keyword'));
        $kategori = (int) ($this->request->getGet('kategori') ?? 0);
        $tahun = trim((string) $this->request->getGet('tahun'));

        $rows = $ebookModel->getFiltered($keyword, $kategori, $tahun);

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function kategori(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $kategoriEbookModel = new KategoriEbookModel();
        $rows = $kategoriEbookModel->getAll();

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function kategoriSave(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $kategoriEbookModel = new KategoriEbookModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $nama = trim((string) $this->request->getPost('nama_kategori'));

        if ($nama === '') {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Nama kategori wajib diisi.',
            ]);
        }

        if ($id > 0) {
            $kategoriEbookModel->saveKategori($id, [
                'nama_kategori' => $nama,
            ]);
        } else {
            $kategoriEbookModel->saveKategori(0, [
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

        $kategoriEbookModel = new KategoriEbookModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID kategori tidak valid.',
            ]);
        }

        $count = $kategoriEbookModel->countUsedByEbook($id);
        if ($count > 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Kategori sedang dipakai.',
            ]);
        }

        $kategoriEbookModel->deleteById($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $ebookModel = new EbookModel();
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

        $pdfResult = $this->handleEbookPdfUpload();
        if (isset($pdfResult['error'])) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => $pdfResult['error'],
            ]);
        }

        if ($id === 0 && empty($pdfResult)) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'File PDF wajib diupload.',
            ]);
        }

        $coverBaru = $this->handleEbookCoverUpload();

        if ($id > 0) {
            $old = $ebookModel->find($id);
            if (!$old) {
                return $this->response->setJSON([
                    'ok' => false,
                    'message' => 'Data tidak ditemukan.',
                ]);
            }

            $data = [
                'judul' => $judul,
                'penulis' => $penulis,
                'tahun' => $tahun,
                'kategori_id' => $kategori,
            ];

            if ($coverBaru !== '') {
                $data['cover'] = $coverBaru;
                if (!empty($old['cover'])) {
                    $oldPath = FCPATH . 'uploads/ebook/cover/' . $old['cover'];
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }

            if (!empty($pdfResult)) {
                $data['file_pdf'] = $pdfResult['name'];
                $data['ukuran_file'] = $pdfResult['size'];
                if (!empty($old['file_pdf'])) {
                    $oldPath = FCPATH . 'uploads/ebook/file/' . $old['file_pdf'];
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }

            $ebookModel->saveEbook($id, $data);
        } else {
            $ebookModel->saveEbook(0, [
                'judul' => $judul,
                'penulis' => $penulis,
                'tahun' => $tahun,
                'kategori_id' => $kategori,
                'cover' => $coverBaru,
                'file_pdf' => $pdfResult['name'] ?? '',
                'ukuran_file' => $pdfResult['size'] ?? 0,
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

        $ebookModel = new EbookModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID ebook tidak valid.',
            ]);
        }

        $old = $ebookModel->find($id);
        if ($old) {
            if (!empty($old['cover'])) {
                $oldPath = FCPATH . 'uploads/ebook/cover/' . $old['cover'];
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            if (!empty($old['file_pdf'])) {
                $oldPath = FCPATH . 'uploads/ebook/file/' . $old['file_pdf'];
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
        }

        $ebookModel->deleteById($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }

    public function preview()
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $ebookModel = new EbookModel();
        $id = (int) ($this->request->getGet('id') ?? 0);
        $data = $ebookModel->find($id);
        if (!$data) {
            return $this->response->setStatusCode(404)->setBody('File tidak ditemukan');
        }

        $filePath = FCPATH . 'uploads/ebook/file/' . $data['file_pdf'];
        if (!is_file($filePath)) {
            return $this->response->setStatusCode(404)->setBody('File tidak ditemukan di server');
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $data['file_pdf'] . '"')
            ->setBody(file_get_contents($filePath));
    }
}
