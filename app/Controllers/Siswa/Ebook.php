<?php

namespace App\Controllers\Siswa;

use App\Models\EbookModel;
use App\Models\KategoriEbookModel;

class Ebook extends \App\Controllers\Siswa
{
    public function index()
    {
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }

        $kategoriModel = new KategoriEbookModel();
        $kategori = $kategoriModel->orderBy('id', 'ASC')->findAll();

        return view('siswa/ebook', [
            'kategori' => $kategori,
        ]);
    }

    public function ajax()
    {
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }

        $ebookModel = new EbookModel();
        $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));
        $kategori = (int) ($this->request->getGet('kategori') ?? 0);
        $tahun = trim((string) ($this->request->getGet('tahun') ?? ''));

        $rows = $ebookModel->getFiltered($keyword, $kategori, $tahun);

        if (empty($rows)) {
            return $this->response->setBody(
                "<div class='col-12 text-center text-muted py-4'>Belum ada e-book</div>"
            );
        }

        $html = '';
        foreach ($rows as $row) {
            $cover = '';
            if (!empty($row['cover'])) {
                $cover = "<img src='" . base_url('uploads/ebook/cover/' . $row['cover']) . "' class='card-img-top' style='height:200px;object-fit:cover;'>";
            } else {
                $cover = "<div class='bg-light d-flex align-items-center justify-content-center' style='height:200px;'>
                            <span class='text-muted'>No Cover</span>
                          </div>";
            }

            $size = $row['ukuran_file'] ? round($row['ukuran_file'] / 1024 / 1024, 2) . ' MB' : '-';
            $judul = esc($row['judul'] ?? '');
            $penulis = esc($row['penulis'] ?? '');
            $tahun = esc($row['tahun'] ?? '');
            $kategori = esc($row['nama_kategori'] ?? '');
            $file = $row['file_pdf'] ?? '';

            $html .= "<div class='col-6 col-md-2 mb-4'>
                <div class='card shadow-sm h-100'>
                    {$cover}
                    <div class='card-body d-flex flex-column'>
                        <h6 class='fw-bold mb-1'>{$judul}</h6>
                        <div class='text-muted small mb-2'>{$penulis} • {$tahun}</div>
                        <div class='mb-2'><span class='badge bg-secondary'>{$kategori}</span></div>
                        <div class='text-muted small mb-3'>Ukuran: {$size}</div>
                        <div class='mt-auto'>
                            <a href='" . base_url('uploads/ebook/file/' . $file) . "'
                               target='_blank'
                               class='btn btn-info btn-sm'>
                               <i class='bi bi-eye'></i> Baca
                            </a>
                        </div>
                    </div>
                </div>
            </div>";
        }

        return $this->response->setBody($html);
    }
}
