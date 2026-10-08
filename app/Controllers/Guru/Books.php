<?php

namespace App\Controllers\Guru;

use App\Models\EbookModel;
use App\Models\KategoriEbookModel;

class Books extends \App\Controllers\Guru
{
    public function data()
    {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }

        $ebookModel = new EbookModel();
        $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));
        $kategori = (int) ($this->request->getGet('kategori') ?? 0);

        $rows = $ebookModel->getFiltered($keyword, $kategori, '');

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }

    public function categories()
    {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }

        $kategoriModel = new KategoriEbookModel();
        $rows = $kategoriModel->orderBy('nama_kategori', 'ASC')->findAll();

        return $this->response->setJSON([
            'data' => $rows,
        ]);
    }
}
