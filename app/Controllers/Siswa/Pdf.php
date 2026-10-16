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
            $judul = esc($row['judul'] ?? 'Dokumen PDF');
            $kategori = esc($row['nama_kategori'] ?? 'Umum');
            $file = $row['file_pdf'] ?? '';

            $html .= "<tr>
                <td class='ps-3 ps-md-4'>
                    <div class='d-flex align-items-center gap-2 gap-md-3'>
                        <div class='pdf-icon-badge'>
                            <i class='bi bi-file-earmark-pdf-fill'></i>
                        </div>
                        <div style='min-width: 0;'>
                            <div class='fw-semibold text-dark text-truncate' style='max-width: 230px;' title='{$judul}'>{$judul}</div>
                            <span class='badge bg-light text-muted border d-inline-block d-sm-none mt-1' style='font-size: 0.68rem;'>{$kategori}</span>
                        </div>
                    </div>
                </td>
                <td class='d-none d-sm-table-cell'>
                    <span class='badge bg-light text-primary border px-2 py-1'>{$kategori}</span>
                </td>
                <td class='text-muted small'><span class='text-nowrap'>{$size}</span></td>
                <td class='text-center'>
                    <a href='" . base_url('uploads/pdf/file/' . $file) . "'
                       target='_blank'
                       class='btn btn-danger btn-sm rounded-pill btn-baca-pdf shadow-sm'>
                       <i class='bi bi-eye-fill me-1'></i> Baca
                    </a>
                </td>
            </tr>";
        }

        return $this->response->setBody($html);
    }
}
