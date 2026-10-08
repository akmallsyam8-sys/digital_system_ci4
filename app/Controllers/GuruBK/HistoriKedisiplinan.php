<?php

namespace App\Controllers\GuruBK;

use App\Controllers\BaseController;

class HistoriKedisiplinan extends \App\Controllers\GuruBK
{
    public function index()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_ta = $this->request->getGet('ta'); // filter
        
        $semua_ta = $db->table('tb_tahun_ajaran')->orderBy('tanggal_mulai', 'DESC')->get()->getResultArray();
        
        // Base where for filtering
        $whereTa = [];
        if (!empty($id_ta) && $id_ta != 'all') {
            $whereTa['p.id_tahun_ajaran'] = $id_ta;
        }

        // 1. Top 5 Kategori Pelanggaran
        $builderTopKat = $db->table('tb_pelanggaran_siswa p')
            ->select('k.nama_pelanggaran, COUNT(p.id) as total_kasus')
            ->join('tb_kategori_pelanggaran k', 'k.id = p.id_kategori')
            ->groupBy('p.id_kategori')
            ->orderBy('total_kasus', 'DESC')
            ->limit(5);
        if (!empty($id_ta) && $id_ta != 'all') $builderTopKat->where('p.id_tahun_ajaran', $id_ta);
        $top_kategori = $builderTopKat->get()->getResultArray();

        // 2. Top 5 Siswa Pelanggaran Terbanyak
        $builderTopSiswa = $db->table('tb_pelanggaran_siswa p')
            ->select('s.nama, s.nis, SUM(k.poin) as total_poin_minus, COUNT(p.id) as total_kasus')
            ->join('tb_siswa s', 's.id = p.id_siswa')
            ->join('tb_kategori_pelanggaran k', 'k.id = p.id_kategori')
            ->groupBy('p.id_siswa')
            ->orderBy('total_poin_minus', 'DESC')
            ->limit(10);
        if (!empty($id_ta) && $id_ta != 'all') $builderTopSiswa->where('p.id_tahun_ajaran', $id_ta);
        $top_siswa = $builderTopSiswa->get()->getResultArray();

        // 3. Data Histori Pelanggaran Lengkap
        $builderHistori = $db->table('tb_pelanggaran_siswa p')
            ->select('p.*, s.nama as nama_siswa, s.nis, k.nama_pelanggaran, k.poin, ta.nama_tahun, ta.semester')
            ->join('tb_siswa s', 's.id = p.id_siswa')
            ->join('tb_kategori_pelanggaran k', 'k.id = p.id_kategori')
            ->join('tb_tahun_ajaran ta', 'ta.id = p.id_tahun_ajaran', 'left')
            ->orderBy('p.tanggal', 'DESC')
            ->orderBy('p.id', 'DESC');
        if (!empty($id_ta) && $id_ta != 'all') $builderHistori->where('p.id_tahun_ajaran', $id_ta);
        $histori_pelanggaran = $builderHistori->get()->getResultArray();
        
        // 4. Data Histori Penghargaan Lengkap
        $builderPenghargaan = $db->table('tb_penghargaan_siswa ph')
            ->select('ph.*, s.nama as nama_siswa, s.nis, kp.nama_penghargaan, kp.poin, ta.nama_tahun, ta.semester')
            ->join('tb_siswa s', 's.id = ph.id_siswa')
            ->join('tb_kategori_penghargaan kp', 'kp.id = ph.id_kategori_penghargaan')
            ->join('tb_tahun_ajaran ta', 'ta.id = ph.id_tahun_ajaran', 'left')
            ->orderBy('ph.tanggal', 'DESC')
            ->orderBy('ph.id', 'DESC');
        if (!empty($id_ta) && $id_ta != 'all') $builderPenghargaan->where('ph.id_tahun_ajaran', $id_ta);
        $histori_penghargaan = $builderPenghargaan->get()->getResultArray();

        $data = [
            'title' => 'Histori & Statistik Kedisiplinan',
            'semua_ta' => $semua_ta,
            'id_ta' => $id_ta ?: 'all',
            'top_kategori' => $top_kategori,
            'top_siswa' => $top_siswa,
            'histori_pelanggaran' => $histori_pelanggaran,
            'histori_penghargaan' => $histori_penghargaan
        ];

        return view('gurubk/pelanggaran/histori', $data);
    }
}
