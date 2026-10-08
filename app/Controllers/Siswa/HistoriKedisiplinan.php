<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;

class HistoriKedisiplinan extends \App\Controllers\Siswa
{
    public function index()
    {
        if ($redirect = $this->requireSiswa()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_siswa = session()->get('id');
        $id_ta = $this->request->getGet('ta'); // filter
        
        $semua_ta = $db->table('tb_tahun_ajaran')->orderBy('tanggal_mulai', 'DESC')->get()->getResultArray();
        
        // Data Histori Pelanggaran Siswa ini
        $builderPelanggaran = $db->table('tb_pelanggaran_siswa p')
            ->select('p.*, k.nama_pelanggaran, k.poin, ta.nama_tahun, ta.semester')
            ->join('tb_kategori_pelanggaran k', 'k.id = p.id_kategori')
            ->join('tb_tahun_ajaran ta', 'ta.id = p.id_tahun_ajaran', 'left')
            ->where('p.id_siswa', $id_siswa)
            ->orderBy('p.tanggal', 'DESC')
            ->orderBy('p.id', 'DESC');
        if (!empty($id_ta) && $id_ta != 'all') $builderPelanggaran->where('p.id_tahun_ajaran', $id_ta);
        $histori_pelanggaran = $builderPelanggaran->get()->getResultArray();
        
        // Data Histori Penghargaan Siswa ini
        $builderPenghargaan = $db->table('tb_penghargaan_siswa ph')
            ->select('ph.*, kp.nama_penghargaan, kp.poin, ta.nama_tahun, ta.semester')
            ->join('tb_kategori_penghargaan kp', 'kp.id = ph.id_kategori_penghargaan')
            ->join('tb_tahun_ajaran ta', 'ta.id = ph.id_tahun_ajaran', 'left')
            ->where('ph.id_siswa', $id_siswa)
            ->orderBy('ph.tanggal', 'DESC')
            ->orderBy('ph.id', 'DESC');
        if (!empty($id_ta) && $id_ta != 'all') $builderPenghargaan->where('ph.id_tahun_ajaran', $id_ta);
        $histori_penghargaan = $builderPenghargaan->get()->getResultArray();

        $data = [
            'title' => 'Histori Kedisiplinan Saya',
            'semua_ta' => $semua_ta,
            'id_ta' => $id_ta ?: 'all',
            'histori_pelanggaran' => $histori_pelanggaran,
            'histori_penghargaan' => $histori_penghargaan
        ];

        return view('siswa/histori_kedisiplinan', $data);
    }
}
