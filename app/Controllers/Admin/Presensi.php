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
                SELECT ap.*, s.nama as nama_siswa, s.nis,
                       COALESCE((SELECT GROUP_CONCAT(m.nama_mapel SEPARATOR ' & ') FROM tb_mata_pelajaran m WHERE FIND_IN_SET(m.id, j.id_mapel) OR j.id_mapel = m.id), 'Mapel') as nama_mapel,
                       COALESCE((SELECT GROUP_CONCAT(g.nama SEPARATOR ' & ') FROM tb_guru g WHERE FIND_IN_SET(g.id, j.id_guru) OR j.id_guru = g.id), 'Guru') as nama_guru,
                       j.jam_mulai, j.jam_selesai
                FROM tb_absensi_pelajaran ap
                JOIN tb_siswa s ON ap.id_siswa = s.id
                JOIN tb_jadwal_mengajar j ON ap.id_jadwal = j.id
                WHERE ap.tanggal = ? AND (FIND_IN_SET(?, j.id_kelas) OR j.id_kelas = ?)
                ORDER BY j.jam_mulai ASC, s.nama ASC
            ", [$tanggal, $id_kelas, $id_kelas])->getResultArray();
        }

        return view('admin/presensi_pelajaran', [
            'tanggal' => $tanggal,
            'id_kelas' => $id_kelas,
            'kelas' => $kelas,
            'rows' => $rows,
        ]);
    }
}
