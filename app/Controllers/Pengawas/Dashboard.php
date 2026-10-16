<?php

namespace App\Controllers\Pengawas;

use App\Models\PengawasKegiatanModel;

class Dashboard extends \App\Controllers\Pengawas
{
    public function index()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        // 1. Tahun Ajaran Aktif
        $tahunAktif = $db->table('tb_tahun_ajaran')->where('is_active', 1)->get()->getRowArray();
        $idTahunAktif = $tahunAktif['id'] ?? 0;

        // 2. Total Kegiatan di Tahun Aktif
        $totalKegiatan = 0;
        if ($idTahunAktif) {
            $totalKegiatan = $db->table('tb_pengawas_kegiatan')
                                ->where('id_tahun_ajaran', $idTahunAktif)
                                ->countAllResults();
        }

        // 3. Total Guru Yang Terdaftar dalam Kegiatan
        $totalPeserta = 0;
        if ($idTahunAktif) {
            $queryPeserta = $db->query("
                SELECT COUNT(DISTINCT p.id_guru) as total 
                FROM tb_pengawas_peserta p 
                JOIN tb_pengawas_kegiatan k ON p.id_kegiatan = k.id 
                WHERE k.id_tahun_ajaran = ?
            ", [$idTahunAktif])->getRowArray();
            $totalPeserta = (int)($queryPeserta['total'] ?? 0);
        }

        // 4. Kegiatan Hari Ini
        $hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $hariIni = $hariList[date('w')];
        $tanggalHariIni = date('Y-m-d');

        $kegiatanHariIni = [];
        if ($idTahunAktif) {
            $kegiatanHariIni = $db->query("
                SELECT k.*, 
                       (SELECT COUNT(p.id) FROM tb_pengawas_peserta p WHERE p.id_kegiatan = k.id) as total_guru,
                       (SELECT COUNT(a.id) FROM tb_pengawas_absensi a WHERE a.id_kegiatan = k.id AND a.tanggal = ?) as total_absen
                FROM tb_pengawas_kegiatan k 
                WHERE k.id_tahun_ajaran = ? AND k.hari = ?
                ORDER BY k.jam_mulai ASC
            ", [$tanggalHariIni, $idTahunAktif, $hariIni])->getResultArray();
        }

        // 5. Total Presensi Bulan Ini
        $bulanIni = date('Y-m');
        $totalPresensiBulanIni = 0;
        if ($idTahunAktif) {
            $queryPresensi = $db->query("
                SELECT COUNT(a.id) as total 
                FROM tb_pengawas_absensi a 
                JOIN tb_pengawas_kegiatan k ON a.id_kegiatan = k.id 
                WHERE k.id_tahun_ajaran = ? AND DATE_FORMAT(a.tanggal, '%Y-%m') = ?
            ", [$idTahunAktif, $bulanIni])->getRowArray();
            $totalPresensiBulanIni = (int)($queryPresensi['total'] ?? 0);
        }

        // 6. Riwayat Presensi Terkini (5 terbaru)
        $presensiTerbaru = [];
        if ($idTahunAktif) {
            $presensiTerbaru = $db->query("
                SELECT a.*, g.nama as nama_guru, g.nip, k.nama_kegiatan 
                FROM tb_pengawas_absensi a 
                JOIN tb_guru g ON a.id_guru = g.id 
                JOIN tb_pengawas_kegiatan k ON a.id_kegiatan = k.id 
                WHERE k.id_tahun_ajaran = ? 
                ORDER BY a.tanggal DESC, a.id DESC 
                LIMIT 5
            ", [$idTahunAktif])->getResultArray();
        }

        // 7. Ringkasan Semua Kegiatan Pengawasan (Top 5)
        $daftarKegiatan = [];
        if ($idTahunAktif) {
            $daftarKegiatan = $db->query("
                SELECT k.*, 
                       (SELECT COUNT(p.id) FROM tb_pengawas_peserta p WHERE p.id_kegiatan = k.id) as total_guru
                FROM tb_pengawas_kegiatan k 
                WHERE k.id_tahun_ajaran = ? 
                ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), k.jam_mulai ASC
                LIMIT 6
            ", [$idTahunAktif])->getResultArray();
        }

        $data = [
            'tahun_aktif'             => $tahunAktif,
            'total_kegiatan'          => $totalKegiatan,
            'total_peserta'           => $totalPeserta,
            'kegiatan_hari_ini'       => $kegiatanHariIni,
            'total_kegiatan_hari_ini' => count($kegiatanHariIni),
            'total_presensi_bulan_ini'=> $totalPresensiBulanIni,
            'presensi_terbaru'        => $presensiTerbaru,
            'daftar_kegiatan'         => $daftarKegiatan,
            'hari_ini'                => $hariIni,
            'tanggal_hari_ini'        => $tanggalHariIni
        ];

        return view('pengawas/dashboard', $data);
    }
}
