<?php

namespace App\Controllers\Admin;

use App\Models\PresensiGuruModel;
use App\Models\PresensiSiswaModel;

class Presensi extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $presensiModel = new PresensiGuruModel();
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');

        $rows = $presensiModel->getByTanggal($tanggal);

        return view('admin/presensi', [
            'tanggal' => $tanggal,
            'rows' => $rows,
        ]);
    }

    public function siswa()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $presensiModel = new PresensiSiswaModel();
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');

        $rows = $presensiModel->getByTanggal($tanggal);

        return view('admin/presensi_siswa', [
            'tanggal' => $tanggal,
            'rows' => $rows,
        ]);
    }

    public function pelajaran()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
        $id_kelas = $this->request->getGet('id_kelas') ?? '';

        // Fetch Kelas for filter
        $kelas = $db->table('tb_kelas')->orderBy('nama_kelas', 'ASC')->get()->getResultArray();

        $rows = [];
        if ($id_kelas != '') {
            $rows = $db->query("
                SELECT ap.*, s.nama as nama_siswa, s.nis, m.nama_mapel, g.nama as nama_guru, j.jam_mulai, j.jam_selesai
                FROM tb_absensi_pelajaran ap
                JOIN tb_siswa s ON ap.id_siswa = s.id
                JOIN tb_jadwal_mengajar j ON ap.id_jadwal = j.id
                JOIN tb_mata_pelajaran m ON j.id_mapel = m.id
                JOIN tb_guru g ON j.id_guru = g.id
                WHERE ap.tanggal = ? AND j.id_kelas = ?
                ORDER BY j.jam_mulai ASC, s.nama ASC
            ", [$tanggal, $id_kelas])->getResultArray();
        }

        return view('admin/presensi_pelajaran', [
            'tanggal' => $tanggal,
            'id_kelas' => $id_kelas,
            'kelas' => $kelas,
            'rows' => $rows,
        ]);
    }
}
