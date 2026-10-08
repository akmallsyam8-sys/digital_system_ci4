<?php

namespace App\Controllers\Guru;

use App\Models\EbookModel;
use App\Models\KategoriEbookModel;

class Ebook extends \App\Controllers\Guru
{
    public function index()
    {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }

        $kategoriModel = new KategoriEbookModel();
        $kategori = $kategoriModel->orderBy('id', 'ASC')->findAll();

        return view('guru/ebook', [
            'kategori' => $kategori,
        ]);
    }

    public function ajax()
    {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }

        $ebookModel = new EbookModel();
        $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));
        $kategori = (int) ($this->request->getGet('kategori') ?? 0);
        $tahun = trim((string) ($this->request->getGet('tahun') ?? ''));

        $rows = $ebookModel->getFiltered($keyword, $kategori, $tahun);

        foreach ($rows as $row) {
            $cover = '-';
            if (!empty($row['cover'])) {
                $cover = "<img src='" . base_url('uploads/ebook/cover/' . $row['cover']) . "' width='50' height='70' style='object-fit:cover;border-radius:6px;'>";
            }

            $size = $row['ukuran_file'] ? round($row['ukuran_file'] / 1024 / 1024, 2) . ' MB' : '-';

            echo "<tr>
                <td>{$cover}</td>
                <td>" . esc($row['judul'] ?? '') . "</td>
                <td>" . esc($row['penulis'] ?? '') . "</td>
                <td>" . esc($row['tahun'] ?? '') . "</td>
                <td>" . esc($row['nama_kategori'] ?? '') . "</td>
                <td>{$size}</td>
                <td>
                    <a href='" . base_url('uploads/ebook/file/' . ($row['file_pdf'] ?? '')) . "'
                       target='_blank'
                       class='btn btn-info btn-sm'>
                       <i class='bi bi-eye'></i>
                    </a>

                    <button class='btn btn-warning btn-sm'
                        data-bs-toggle='modal'
                        data-bs-target='#modalEbook'
                        onclick=\"modeEdit(
                            {$row['id']},
                            '" . addslashes($row['judul'] ?? '') . "',
                            '" . addslashes($row['penulis'] ?? '') . "',
                            '" . addslashes($row['tahun'] ?? '') . "',
                            '" . addslashes($row['kategori_id'] ?? '') . "'
                        )\">
                        <i class='bi bi-pencil'></i>
                    </button>

                    <a href='" . base_url('guru/ebook/action') . "?aksi=hapus&id={$row['id']}'
                       class='btn btn-danger btn-sm'
                       onclick=\"return confirm('Hapus ebook?')\">
                       <i class='bi bi-trash'></i>
                    </a>
                </td>
            </tr>";
        }
    }

    public function action()
    {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }

        $ebookModel = new EbookModel();
        $aksi = $this->request->getPost('aksi') ?? $this->request->getGet('aksi');

        if ($aksi === 'tambah') {
            $judul = trim((string) $this->request->getPost('judul'));
            $penulis = trim((string) $this->request->getPost('penulis'));
            $tahun = trim((string) $this->request->getPost('tahun'));
            $kategori = (int) ($this->request->getPost('kategori_id') ?? 0);

            $cover = $this->handleEbookCoverUpload();
            $pdf = $this->handleEbookPdfUpload();

            if (isset($pdf['error'])) {
                return redirect()->back()->with('error', $pdf['error']);
            }

            if (empty($pdf)) {
                return redirect()->back()->with('error', 'File PDF wajib diupload.');
            }

            $ebookModel->saveEbook(0, [
                'judul' => $judul,
                'penulis' => $penulis,
                'tahun' => $tahun,
                'kategori_id' => $kategori,
                'cover' => $cover,
                'file_pdf' => $pdf['name'],
                'ukuran_file' => $pdf['size'],
            ]);

            return redirect()->to(base_url('guru/ebook'));
        }

        if ($aksi === 'edit') {
            $id = (int) $this->request->getPost('id');
            $judul = trim((string) $this->request->getPost('judul'));
            $penulis = trim((string) $this->request->getPost('penulis'));
            $tahun = trim((string) $this->request->getPost('tahun'));
            $kategori = (int) ($this->request->getPost('kategori_id') ?? 0);

            $old = $ebookModel->find($id);
            if (!$old) {
                return redirect()->to(base_url('guru/ebook'));
            }

            $data = [
                'judul' => $judul,
                'penulis' => $penulis,
                'tahun' => $tahun,
                'kategori_id' => $kategori,
            ];

            $coverBaru = $this->handleEbookCoverUpload();
            if ($coverBaru !== '') {
                $data['cover'] = $coverBaru;
                if (!empty($old['cover'])) {
                    $oldPath = FCPATH . 'uploads/ebook/cover/' . $old['cover'];
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }

            $pdf = $this->handleEbookPdfUpload();
            if (isset($pdf['error'])) {
                return redirect()->back()->with('error', $pdf['error']);
            }

            if (!empty($pdf)) {
                $data['file_pdf'] = $pdf['name'];
                $data['ukuran_file'] = $pdf['size'];
                if (!empty($old['file_pdf'])) {
                    $oldPath = FCPATH . 'uploads/ebook/file/' . $old['file_pdf'];
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }

            $ebookModel->saveEbook($id, $data);
            return redirect()->to(base_url('guru/ebook'));
        }

        if ($aksi === 'hapus') {
            $id = (int) $this->request->getGet('id');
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
            return redirect()->to(base_url('guru/ebook'));
        }

        return redirect()->to(base_url('guru/ebook'));
    }

    public function read()
    {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }

        $ebookModel = new EbookModel();
        $ebookId = (int) ($this->request->getGet('id') ?? 0);
        if ($ebookId <= 0) {
            return $this->response->setStatusCode(400)->setBody('ID e-book tidak valid.');
        }

        $ebook = $ebookModel->find($ebookId);

        if (!$ebook || empty($ebook['file_pdf'])) {
            return $this->response->setStatusCode(404)->setBody('E-Book tidak ditemukan.');
        }

        $filePath = FCPATH . 'uploads/ebook/file/' . $ebook['file_pdf'];
        if (!is_file($filePath)) {
            return $this->response->setStatusCode(404)->setBody('File E-Book tidak ditemukan di server.');
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $ebook['file_pdf'] . '"')
            ->setHeader('Content-Length', (string) filesize($filePath))
            ->setBody(file_get_contents($filePath));
    }
}
