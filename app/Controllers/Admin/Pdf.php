<?php

namespace App\Controllers\Admin;

use App\Models\KategoriPdfModel;
use App\Models\PdfModel;
use CodeIgniter\HTTP\ResponseInterface;

class Pdf extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        return view('admin/pdf');
    }

    public function data(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $pdfModel = new PdfModel();
        $keyword = trim((string) $this->request->getGet('keyword'));
        $kategori = (int) ($this->request->getGet('kategori') ?? 0);

        $rows = $pdfModel->getFiltered($keyword, $kategori);

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function kategori(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $kategoriPdfModel = new KategoriPdfModel();
        $rows = $kategoriPdfModel->getAll();

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function kategoriSave(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $kategoriPdfModel = new KategoriPdfModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $nama = trim((string) $this->request->getPost('nama_kategori'));

        if ($nama === '') {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Nama kategori wajib diisi.',
            ]);
        }

        if ($id > 0) {
            $kategoriPdfModel->saveKategori($id, [
                'nama_kategori' => $nama,
            ]);
        } else {
            $kategoriPdfModel->saveKategori(0, [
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

        $kategoriPdfModel = new KategoriPdfModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID kategori tidak valid.',
            ]);
        }

        $count = $kategoriPdfModel->countUsedByPdf($id);
        if ($count > 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Kategori sedang dipakai, tidak bisa dihapus.',
            ]);
        }

        $kategoriPdfModel->deleteById($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $pdfModel = new PdfModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        $judul = trim((string) $this->request->getPost('judul'));
        $kategori = (int) ($this->request->getPost('kategori_id') ?? 0);
        $deskripsi = trim((string) $this->request->getPost('deskripsi'));

        if ($judul === '' || $kategori <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Judul dan kategori wajib diisi.',
            ]);
        }

        $pdfResult = $this->handlePdfUpload();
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

        if ($id > 0) {
            $old = $pdfModel->find($id);
            if (!$old) {
                return $this->response->setJSON([
                    'ok' => false,
                    'message' => 'Data tidak ditemukan.',
                ]);
            }

            $data = [
                'judul' => $judul,
                'kategori_id' => $kategori,
                'deskripsi' => $deskripsi,
            ];

            if (!empty($pdfResult)) {
                $data['file_pdf'] = $pdfResult['name'];
                $data['ukuran_file'] = $pdfResult['size'];
                if (!empty($old['file_pdf'])) {
                    $oldPath = FCPATH . 'uploads/pdf/file/' . $old['file_pdf'];
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }

            $pdfModel->savePdf($id, $data);
        } else {
            $pdfModel->savePdf(0, [
                'judul' => $judul,
                'kategori_id' => $kategori,
                'deskripsi' => $deskripsi,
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

        $pdfModel = new PdfModel();
        $id = (int) ($this->request->getPost('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'ID PDF tidak valid.',
            ]);
        }

        $old = $pdfModel->find($id);
        if ($old && !empty($old['file_pdf'])) {
            $oldPath = FCPATH . 'uploads/pdf/file/' . $old['file_pdf'];
            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }

        $pdfModel->deleteById($id);

        return $this->response->setJSON([
            'ok' => true,
        ]);
    }

    public function preview()
    {
        if ($redirect = $this->requireAdminOrPustakawan()) {
            return $redirect;
        }

        $pdfModel = new PdfModel();
        $id = (int) ($this->request->getGet('id') ?? 0);
        if ($id <= 0) {
            return $this->response->setStatusCode(400)->setBody('ID tidak valid.');
        }

        $data = $pdfModel->find($id);
        if (!$data) {
            return $this->response->setStatusCode(404)->setBody('Data PDF tidak ditemukan.');
        }

        $filePath = FCPATH . 'uploads/pdf/file/' . $data['file_pdf'];
        if (!is_file($filePath)) {
            return $this->response->setStatusCode(404)->setBody('File tidak ditemukan di server.');
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $data['file_pdf'] . '"')
            ->setHeader('Content-Length', (string) filesize($filePath))
            ->setBody(file_get_contents($filePath));
    }
}
