<?php

namespace App\Controllers\Pengawas;

use App\Controllers\BaseController;

class Nihai extends \App\Controllers\Pengawas
{
    public function index()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        helper('tahun');
        $tahun_aktif = get_tahun_aktif();
        $id_tahun = $tahun_aktif ? (int)$tahun_aktif['id'] : 0;

        // Ambil periode di tahun aktif
        $periode = $db->query("
            SELECT p.*, pr.nama_program, t.nama_tahun, t.semester,
                   (SELECT COUNT(*) FROM tb_nihai_peserta ps WHERE ps.id_periode = p.id) as total_peserta,
                   (SELECT COUNT(*) FROM tb_nihai_ujian u WHERE u.id_periode = p.id) as total_ujian
            FROM tb_nihai_periode p
            JOIN tb_program pr ON p.id_program = pr.id
            JOIN tb_tahun_ajaran t ON p.id_tahun_ajaran = t.id
            WHERE p.id_tahun_ajaran = ?
            ORDER BY p.id DESC
        ", [$id_tahun])->getResultArray();

        // Ambil seluruh mata ujian beserta progres penilaian oleh masing-masing guru
        $monitoring = $db->query("
            SELECT u.*, p.nama_periode, p.status as status_periode, pr.nama_program, g.nama as nama_guru,
                   (SELECT COUNT(*) FROM tb_nihai_peserta ps WHERE ps.id_periode = u.id_periode) as total_peserta,
                   (SELECT COUNT(*) FROM tb_nihai_nilai_ujian nu WHERE nu.id_ujian = u.id AND nu.nilai_akhir_ujian IS NOT NULL) as total_dinilai
            FROM tb_nihai_ujian u
            JOIN tb_nihai_periode p ON u.id_periode = p.id
            JOIN tb_program pr ON p.id_program = pr.id
            JOIN tb_guru g ON u.id_guru_penguji = g.id
            WHERE p.id_tahun_ajaran = ?
            ORDER BY p.id DESC, u.urutan ASC
        ", [$id_tahun])->getResultArray();

        return view('pengawas/nihai/index', [
            'tahun_aktif' => $tahun_aktif,
            'periode'     => $periode,
            'monitoring'  => $monitoring,
        ]);
    }
}
