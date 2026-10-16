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
                $cover = "<div class='ebook-cover-wrap'>
                            <img src='" . base_url('uploads/ebook/cover/' . $row['cover']) . "' class='ebook-cover-img' alt='Cover'>
                          </div>";
            } else {
                $cover = "<div class='ebook-cover-wrap d-flex flex-column align-items-center justify-content-center text-muted'>
                            <i class='bi bi-journal-bookmark fs-1 opacity-50 mb-1'></i>
                            <span class='small fw-semibold opacity-75'>No Cover</span>
                          </div>";
            }

            $size = $row['ukuran_file'] ? round($row['ukuran_file'] / 1024 / 1024, 2) . ' MB' : '-';
            $judul = esc($row['judul'] ?? 'Tanpa Judul');
            $penulis = esc($row['penulis'] ?? '-');
            $tahun = esc($row['tahun'] ?? '');
            $kategori = esc($row['nama_kategori'] ?? 'Umum');
            $file = $row['file_pdf'] ?? '';

            $metaTahun = $tahun ? " • {$tahun}" : "";

            $html .= "<div class='col-6 col-sm-4 col-md-3 col-xl-2'>
                <div class='card shadow-sm h-100 ebook-card'>
                    {$cover}
                    <div class='card-body p-2 p-sm-3 d-flex flex-column'>
                        <span class='badge bg-light text-primary border mb-1 align-self-start ebook-badge'>{$kategori}</span>
                        <h6 class='fw-bold mb-1 text-dark' title='{$judul}'>{$judul}</h6>
                        <div class='text-muted small mb-2 ebook-meta text-truncate'>{$penulis}{$metaTahun}</div>
                        <div class='text-muted small mb-3 ebook-meta'><i class='bi bi-file-earmark-arrow-down me-1'></i>{$size}</div>
                        <div class='mt-auto pt-1'>
                            <a href='" . base_url('uploads/ebook/file/' . $file) . "'
                               target='_blank'
                               class='btn btn-primary btn-sm w-100 rounded-pill btn-baca shadow-sm'>
                               <i class='bi bi-book-half me-1'></i> Baca
                            </a>
                        </div>
                    </div>
                </div>
            </div>";
        }

        return $this->response->setBody($html);
    }
}
