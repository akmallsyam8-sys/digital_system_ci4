<?php

namespace App\Controllers\Guru;

use App\Models\KategoriPdfModel;
use App\Models\PdfModel;

class Pdf extends \App\Controllers\Guru
{
    public function index()
    {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }

        $kategoriModel = new KategoriPdfModel();
        $kategori = $kategoriModel->orderBy('id', 'ASC')->findAll();

        return view('guru/pdf', [
            'kategori' => $kategori,
        ]);
    }

    public function ajax()
    {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }

        $pdfModel = new PdfModel();
        $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));
        $kategori = (int) ($this->request->getGet('kategori') ?? 0);

        $rows = $pdfModel->getFiltered($keyword, $kategori);

        if (empty($rows)) {
            echo "<tr>
                    <td colspan='4' class='text-center'>
                        Data tidak ditemukan
                    </td>
                  </tr>";
            return;
        }

        foreach ($rows as $row) {
            $size = $row['ukuran_file'] ? round($row['ukuran_file'] / 1024 / 1024, 2) . ' MB' : '-';
            echo "<tr>
                <td>" . esc($row['judul'] ?? '') . "</td>
                <td>" . esc($row['nama_kategori'] ?? '') . "</td>
                <td>{$size}</td>
                <td>
                    <a href='" . base_url('uploads/pdf/file/' . ($row['file_pdf'] ?? '')) . "'
                       target='_blank'
                       class='btn btn-info btn-sm'>
                       <i class='bi bi-eye'></i>
                    </a>

                    <button class='btn btn-warning btn-sm'
                        data-bs-toggle='modal'
                        data-bs-target='#modalPdf'
                        onclick=\"modeEdit(
                            {$row['id']},
                            '" . addslashes($row['judul'] ?? '') . "',
                            '" . addslashes($row['kategori_id'] ?? '') . "'
                        )\">
                        <i class='bi bi-pencil'></i>
                    </button>

                    <a href='" . base_url('guru/pdf/action') . "?aksi=hapus&id={$row['id']}'
                       class='btn btn-danger btn-sm'
                       onclick=\"return confirm('Hapus PDF?')\">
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

        $pdfModel = new PdfModel();
        $aksi = $this->request->getPost('aksi') ?? $this->request->getGet('aksi');

        if ($aksi === 'tambah') {
            $judul = trim((string) $this->request->getPost('judul'));
            $kategori = (int) ($this->request->getPost('kategori_id') ?? 0);

            $pdf = $this->handlePdfUpload();
            if (isset($pdf['error'])) {
                return redirect()->back()->with('error', $pdf['error']);
            }

            if (empty($pdf)) {
                return redirect()->back()->with('error', 'File PDF wajib diupload.');
            }

            $pdfModel->savePdf(0, [
                'judul' => $judul,
                'kategori_id' => $kategori,
                'file_pdf' => $pdf['name'],
                'ukuran_file' => $pdf['size'],
            ]);

            return redirect()->to(base_url('guru/pdf'));
        }

        if ($aksi === 'edit') {
            $id = (int) $this->request->getPost('id');
            $judul = trim((string) $this->request->getPost('judul'));
            $kategori = (int) ($this->request->getPost('kategori_id') ?? 0);

            $old = $pdfModel->find($id);
            if (!$old) {
                return redirect()->to(base_url('guru/pdf'));
            }

            $data = [
                'judul' => $judul,
                'kategori_id' => $kategori,
            ];

            $pdf = $this->handlePdfUpload();
            if (isset($pdf['error'])) {
                return redirect()->back()->with('error', $pdf['error']);
            }

            if (!empty($pdf)) {
                $data['file_pdf'] = $pdf['name'];
                $data['ukuran_file'] = $pdf['size'];
                if (!empty($old['file_pdf'])) {
                    $oldPath = FCPATH . 'uploads/pdf/file/' . $old['file_pdf'];
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }

            $pdfModel->savePdf($id, $data);
            return redirect()->to(base_url('guru/pdf'));
        }

        if ($aksi === 'hapus') {
            $id = (int) $this->request->getGet('id');
            $old = $pdfModel->find($id);
            if ($old && !empty($old['file_pdf'])) {
                $oldPath = FCPATH . 'uploads/pdf/file/' . $old['file_pdf'];
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            $pdfModel->deleteById($id);
            return redirect()->to(base_url('guru/pdf'));
        }

        return redirect()->to(base_url('guru/pdf'));
    }
}
