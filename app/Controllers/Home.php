<?php

namespace App\Controllers;

use Config\Database;
use App\Models\PengaturanLandingModel;

class Home extends BaseController
{
    public function index()
    {
        $db = Database::connect();

        $qBuku = $db->query('SELECT COUNT(*) AS total FROM tb_buku');
        $dBuku = $qBuku->getRowArray();

        $qPdf = $db->query('SELECT COUNT(*) AS total FROM tb_pdf');
        $dPdf = $qPdf->getRowArray();

        $qRandomBuku = $db->query(
            'SELECT tb_buku.*, tb_kategori.nama_kategori
             FROM tb_buku
             LEFT JOIN tb_kategori ON tb_buku.kategori_id = tb_kategori.id
             ORDER BY tb_buku.id DESC
             LIMIT 12'
        );
        $randomBuku = $qRandomBuku->getResultArray();

        $landingModel = new PengaturanLandingModel();
        $landingSettings = $landingModel->first() ?? [
            'hero_title' => 'Transformasi <span class="text-gradient">Sekolah Digital</span> Masa Depan',
            'hero_subtitle' => 'Sistem terintegrasi untuk presensi, e-learning, dan perpustakaan digital. Cepat, efisien, dan elegan.',
            'hero_image' => ''
        ];

        return view('landing/index', [
            'totalBuku' => $dBuku['total'] ?? 0,
            'totalPdf' => $dPdf['total'] ?? 0,
            'randomBuku' => $randomBuku,
            'landingSettings' => $landingSettings
        ]);
    }
}
