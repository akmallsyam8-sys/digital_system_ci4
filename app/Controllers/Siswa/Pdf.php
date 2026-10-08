<?php

namespace App\Controllers\Siswa;

use App\Models\KategoriPdfModel;
use App\Models\PdfModel;

class Pdf extends \App\Controllers\Siswa
{
    public function index()
    {
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }

        $kategoriModel = new KategoriPdfModel();
        $kategori = $kategoriModel->orderBy('id', 'ASC')->findAll();

        return view('siswa/pdf', [
            'kategori' => $kategori,
        ]);
    }

    public function ajax()
    {
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }

        $pdfModel = new PdfModel();
        $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));
        $kategori = (int) ($this->request->getGet('kategori') ?? 0);

        $rows = $pdfModel->getFiltered($keyword, $kategori);

        if (empty($rows)) {
            return $this->response->setBody("<tr>
                    <td colspan='4' class='text-center'>
                        Data tidak ditemukan
                    </td>
                  </tr>");
        }

        $html = '';
        foreach ($rows as $row) {
            $size = $row['ukuran_file'] ? round($row['ukuran_file'] / 1024 / 1024, 2) . ' MB' : '-';
            $html .= "<tr>
                <td>" . esc($row['judul'] ?? '') . "</td>
                <td>" . esc($row['nama_kategori'] ?? '') . "</td>
                <td>{$size}</td>
                <td>
                    <a href='" . base_url('uploads/pdf/file/' . ($row['file_pdf'] ?? '')) . "'
                       target='_blank'
                       class='btn btn-info btn-sm'>
                       <i class='bi bi-eye'></i>
                    </a>
                </td>
            </tr>";
        }

        return $this->response->setBody($html);
    }
}
