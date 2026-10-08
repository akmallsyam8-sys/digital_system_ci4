<?php

namespace App\Controllers\GuruBK;

use App\Controllers\BaseController;
use App\Models\PresensiSiswaModel;

class RekapPresensi extends \App\Controllers\GuruBK
{
    public function index()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $session = session();
        if (!$session->get('login') || $session->get('role') !== 'gurubk') {
            return redirect()->to(base_url('login'));
        }

        // Default to last 7 days including today
        $tanggal_awal = $this->request->getGet('tanggal_awal') ?? date('Y-m-d', strtotime('-6 days'));
        $tanggal_akhir = $this->request->getGet('tanggal_akhir') ?? date('Y-m-d');
        $namaFilter = (string) ($this->request->getGet('nama') ?? '');
        $statusFilter = (string) ($this->request->getGet('status') ?? '');
        
        $presensiModel = new PresensiSiswaModel();
        $pengaturanModel = new \App\Models\PengaturanPresensiModel();
        $pengaturan = $pengaturanModel->first();
        $batasMasuk = $pengaturan ? $pengaturan['jam_masuk'] : '07:00:00';
        
        // Ambil hari aktif sekolah BERDASARKAN data absensi nyata di database
        $db = \Config\Database::connect();
        
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 1;
        
        $activeDaysQuery = $db->table('tb_presensi_siswa')
                              ->select('tanggal')
                              ->distinct()
                              ->where('tanggal >=', $tanggal_awal)
                              ->where('tanggal <=', $tanggal_akhir)
                              ->where('id_tahun_ajaran', $id_tahun_ajaran)
                              ->orderBy('tanggal', 'ASC')
                              ->get()->getResultArray();
                              
        $dates = array_column($activeDaysQuery, 'tanggal');

        $siswaList = $presensiModel->getAllSiswa();
        $rawPresensi = $presensiModel->getPresensiRange($tanggal_awal, $tanggal_akhir, $id_tahun_ajaran);
        
        $presensiIndexed = [];
        foreach($rawPresensi as $p) {
            $presensiIndexed[$p['id_siswa'] . '_' . $p['tanggal']] = $p;
        }

        $rekapData = [];
        foreach($siswaList as $siswa) {
            // Filter Nama
            if ($namaFilter !== '' && stripos($siswa['nama'], $namaFilter) === false) {
                continue;
            }

            $stats = ['hadir' => 0, 'terlambat' => 0, 'bolos' => 0, 'tidak_hadir' => 0, 'izin' => 0, 'sakit' => 0];

            foreach($dates as $date) {
                $key = $siswa['id'] . '_' . $date;
                $p = $presensiIndexed[$key] ?? null;
                
                $status = $p ? $p['status'] : 'alpa';
                $jam_masuk = $p ? $p['jam_masuk'] : '00:00:00';

                // Hanya cek keterlambatan jika statusnya benar-benar hadir/terlambat (mengabaikan 00:00:00 milik izin/sakit)
                if ($jam_masuk !== '00:00:00' && $jam_masuk > $batasMasuk && in_array($status, ['hadir', 'terlambat'])) {
                    $stats['terlambat']++;
                }

                if ($status === 'hadir') {
                    if ($jam_masuk <= $batasMasuk) $stats['hadir']++;
                } elseif ($status === 'terlambat') {
                    // Sudah dihitung di atas
                } elseif ($status === 'bolos') {
                    $stats['bolos']++;
                } elseif ($status === 'sakit') {
                    $stats['sakit']++;
                } elseif ($status === 'izin') {
                    $stats['izin']++;
                } else {
                    $stats['tidak_hadir']++;
                }
            }

            // Use dynamic scores from settings, fallback to defaults if not found
            $pAlpa = $pengaturan['poin_alpa'] ?? 3;
            $pBolos = $pengaturan['poin_bolos'] ?? 2;
            $pTerlambat = $pengaturan['poin_terlambat'] ?? 1;

            $score = ($stats['tidak_hadir'] * $pAlpa) + ($stats['bolos'] * $pBolos) + ($stats['terlambat'] * $pTerlambat);

            // Filter Status
            if ($statusFilter !== '') {
                if ($statusFilter === 'alpa' && $stats['tidak_hadir'] == 0) continue;
                if ($statusFilter === 'sakit' && $stats['sakit'] == 0) continue;
                if ($statusFilter === 'izin' && $stats['izin'] == 0) continue;
                if ($statusFilter === 'bolos' && $stats['bolos'] == 0) continue;
                if ($statusFilter === 'terlambat' && $stats['terlambat'] == 0) continue;
            }

            $rekapData[] = [
                'id_siswa' => $siswa['id'],
                'nama' => $siswa['nama'],
                'kelas' => $siswa['kelas'],
                'gambar' => $siswa['gambar'],
                'stats' => $stats,
                'score' => $score
            ];
        }

        // Urutkan berdasarkan yang paling tidak disiplin (Skor tertinggi ke terendah) atau berdasarkan filter
        usort($rekapData, function($a, $b) use ($statusFilter) {
            if ($statusFilter !== '') {
                $valA = 0; $valB = 0;
                if ($statusFilter === 'alpa') { $valA = $a['stats']['tidak_hadir']; $valB = $b['stats']['tidak_hadir']; }
                elseif ($statusFilter === 'sakit') { $valA = $a['stats']['sakit']; $valB = $b['stats']['sakit']; }
                elseif ($statusFilter === 'izin') { $valA = $a['stats']['izin']; $valB = $b['stats']['izin']; }
                elseif ($statusFilter === 'bolos') { $valA = $a['stats']['bolos']; $valB = $b['stats']['bolos']; }
                elseif ($statusFilter === 'terlambat') { $valA = $a['stats']['terlambat']; $valB = $b['stats']['terlambat']; }
                
                if ($valA !== $valB) {
                    return $valB <=> $valA;
                }
            }

            if ($a['score'] === $b['score']) {
                return strcmp($a['nama'], $b['nama']);
            }
            return $b['score'] <=> $a['score'];
        });

        return view('gurubk/rekap_presensi', [
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir,
            'namaFilter' => $namaFilter,
            'statusFilter' => $statusFilter,
            'rekap' => $rekapData
        ]);
    }
}
