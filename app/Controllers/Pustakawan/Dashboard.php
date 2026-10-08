<?php

namespace App\Controllers\Pustakawan;

use App\Controllers\BaseController;

class Dashboard extends \App\Controllers\Pustakawan
{
    public function index()
    {
        if ($redirect = $this->requirePustakawan()) { return $redirect; }

        // Pastikan hanya pustakawan yang bisa mengakses
        if (session('role') !== 'pustakawan') {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();
        
        $totalBuku = $db->table('tb_buku')->countAllResults();
        $totalEbook = $db->table('tb_ebook')->countAllResults();
        $totalPdf = $db->table('tb_pdf')->countAllResults();
        $peminjamanAktif = $db->table('tb_peminjaman')->where('status', 'dipinjam')->countAllResults();

        // Aktivitas Terbaru (Peminjaman Terakhir)
        $aktivitas = $db->query("
            SELECT s.nama as nama_siswa, b.judul as judul_buku, p.status, p.tanggal_pinjam
            FROM tb_peminjaman p
            JOIN tb_siswa s ON p.id_siswa = s.id
            JOIN tb_buku b ON p.id_buku = b.id
            ORDER BY p.id DESC LIMIT 5
        ")->getResultArray();

        $data = [
            'title' => 'Dashboard Pustakawan',
            'buku' => $totalBuku,
            'ebook' => $totalEbook,
            'pdf' => $totalPdf,
            'peminjaman' => $peminjamanAktif,
            'aktivitas' => $aktivitas
        ];

        return view('pustakawan/dashboard', $data);
    }
}
