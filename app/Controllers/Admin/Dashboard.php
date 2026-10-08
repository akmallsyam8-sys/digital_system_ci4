<?php

namespace App\Controllers\Admin;

use CodeIgniter\Database\Config;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        return view('admin/dashboard');
    }

    public function stats(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        $totalGuru = $db->table('tb_guru')->countAllResults();
        $totalSiswa = $db->table('tb_siswa')->countAllResults();
        $totalBuku = $db->table('tb_buku')->countAllResults();
        $totalPdf = $db->table('tb_pdf')->countAllResults();

        $tanggalSekarang = date('Y-m-d');
        // Aktivitas terbaru (Guru & Siswa) - Hari ini
        $queryResult = $db->query("
            (SELECT g.nama, p.jam_masuk, 'Guru' as tipe, g.gambar 
             FROM tb_presensi_guru p 
             JOIN tb_guru g ON p.id_guru = g.id 
             WHERE p.tanggal = ?)
            UNION ALL
            (SELECT s.nama, p.jam_masuk, 'Siswa' as tipe, s.gambar 
             FROM tb_presensi_siswa p 
             JOIN tb_siswa s ON p.id_siswa = s.id 
             WHERE p.tanggal = ?)
            ORDER BY jam_masuk DESC LIMIT 5
        ", [$tanggalSekarang, $tanggalSekarang])->getResultArray();

        return $this->response->setJSON([
            'stats' => [
                'guru' => $totalGuru,
                'siswa' => $totalSiswa,
                'buku' => $totalBuku,
                'pdf' => $totalPdf
            ],
            'recent' => $queryResult
        ]);
    }
}
