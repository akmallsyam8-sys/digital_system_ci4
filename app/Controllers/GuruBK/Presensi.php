<?php

namespace App\Controllers\GuruBK;

use App\Controllers\BaseController;
use App\Models\PresensiSiswaModel;

class Presensi extends \App\Controllers\GuruBK
{
    public function index()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $session = session();
        if (!$session->get('login') || $session->get('role') !== 'gurubk') {
            return redirect()->to(base_url('login'));
        }

        $tanggal_awal = $this->request->getGet('tanggal_awal') ?? date('Y-m-d');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir') ?? date('Y-m-d');
        $statusFilter = (string) ($this->request->getGet('status') ?? '');
        $namaFilter = (string) ($this->request->getGet('nama') ?? '');
        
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

        $stats = ['hadir' => 0, 'terlambat' => 0, 'bolos' => 0, 'tidak_hadir' => 0, 'sakit' => 0, 'izin' => 0];
        $finalData = [];

        foreach($dates as $date) {
            foreach($siswaList as $siswa) {
                // Name Filter
                if ($namaFilter !== '' && stripos($siswa['nama'], $namaFilter) === false) {
                    continue;
                }

                $key = $siswa['id'] . '_' . $date;
                $p = $presensiIndexed[$key] ?? null;
                
                $status = $p ? $p['status'] : 'alpa';
                $jam_masuk = $p ? $p['jam_masuk'] : '00:00:00';
                $jam_keluar = $p ? $p['jam_keluar'] : null;

                // Status Filter
                if ($statusFilter !== '') {
                    if ($statusFilter === 'tidak_hadir' && !in_array($status, ['alpa', ''])) {
                        continue;
                    } elseif ($statusFilter === 'terlambat' && !($jam_masuk !== '00:00:00' && $jam_masuk > $batasMasuk)) {
                        continue;
                    } elseif ($statusFilter === 'hadir' && !($status === 'hadir' && $jam_masuk <= $batasMasuk)) {
                        continue;
                    } elseif ($statusFilter === 'bolos' && $status !== 'bolos') {
                        continue;
                    } elseif ($statusFilter === 'sakit' && $status !== 'sakit') {
                        continue;
                    } elseif ($statusFilter === 'izin' && $status !== 'izin') {
                        continue;
                    }
                }

                if ($jam_masuk !== '00:00:00' && $jam_masuk > $batasMasuk) {
                    $stats['terlambat']++;
                }

                if ($status === 'hadir') {
                    if ($jam_masuk <= $batasMasuk) $stats['hadir']++;
                } elseif ($status === 'terlambat') {
                    // Already counted above
                } elseif ($status === 'bolos') {
                    $stats['bolos']++;
                } elseif ($status === 'sakit') {
                    $stats['sakit']++;
                } elseif ($status === 'izin') {
                    $stats['izin']++;
                } else {
                    $stats['tidak_hadir']++;
                }
                
                $finalData[] = [
                    'id_siswa' => $siswa['id'],
                    'nama' => $siswa['nama'],
                    'kelas' => $siswa['kelas'],
                    'gambar' => $siswa['gambar'],
                    'tanggal' => $date,
                    'jam_masuk' => $jam_masuk,
                    'jam_keluar' => $jam_keluar,
                    'status' => $status,
                ];
            }
        }

        return view('gurubk/presensi_siswa', [
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir,
            'statusFilter' => $statusFilter,
            'namaFilter' => $namaFilter,
            'presensi' => $finalData,
            'stats' => $stats,
            'batasMasuk' => $batasMasuk
        ]);
    }

    public function detail($id_siswa)
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $session = session();
        if (!$session->get('login') || $session->get('role') !== 'gurubk') {
            return redirect()->to(base_url('login'));
        }

        $presensiModel = new PresensiSiswaModel();
        
        $db = \Config\Database::connect();
        $siswa = $db->table('tb_siswa')
                    ->select('tb_siswa.*, k.nama_kelas AS kelas')
                    ->join('tb_kelas k', 'k.id = tb_siswa.id_kelas', 'left')
                    ->where('tb_siswa.id', $id_siswa)
                    ->get()
                    ->getRowArray();
        
        if (!$siswa) {
            return redirect()->to(base_url('gurubk/presensi'))->with('error', 'Data siswa tidak ditemukan.');
        }

        $tanggal_awal = $this->request->getGet('tanggal_awal') ?? date('Y-m-01');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir') ?? date('Y-m-d');
        
        $pengaturanModel = new \App\Models\PengaturanPresensiModel();
        $pengaturan = $pengaturanModel->first();
        $batasMasuk = $pengaturan ? $pengaturan['jam_masuk'] : '07:00:00';
        
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 1;
        
        // Ambil hari aktif sekolah BERDASARKAN data absensi nyata di database
        $activeDaysQuery = $db->table('tb_presensi_siswa')
                              ->select('tanggal')
                              ->distinct()
                              ->where('tanggal >=', $tanggal_awal)
                              ->where('tanggal <=', $tanggal_akhir)
                              ->where('id_tahun_ajaran', $id_tahun_ajaran)
                              ->orderBy('tanggal', 'ASC')
                              ->get()->getResultArray();
                              
        $dates = array_column($activeDaysQuery, 'tanggal');

        // Fetch just for this student
        $rawPresensi = $presensiModel->where('id_siswa', $id_siswa)
                                     ->where('tanggal >=', $tanggal_awal)
                                     ->where('tanggal <=', $tanggal_akhir)
                                     ->where('id_tahun_ajaran', $id_tahun_ajaran)
                                     ->findAll();
        
        $presensiIndexed = [];
        foreach($rawPresensi as $p) {
            $presensiIndexed[$p['tanggal']] = $p;
        }

        $stats = ['hadir' => 0, 'terlambat' => 0, 'bolos' => 0, 'tidak_hadir' => 0, 'sakit' => 0, 'izin' => 0];
        $finalData = [];

        foreach($dates as $date) {
            $p = $presensiIndexed[$date] ?? null;
            
            $status = $p ? $p['status'] : 'alpa';
            $jam_masuk = $p ? $p['jam_masuk'] : '00:00:00';
            $jam_keluar = $p ? $p['jam_keluar'] : null;

            if ($jam_masuk !== '00:00:00' && $jam_masuk > $batasMasuk) {
                $stats['terlambat']++;
            }

            if ($status === 'hadir') {
                if ($jam_masuk <= $batasMasuk) $stats['hadir']++;
            } elseif ($status === 'terlambat') {
                // Already counted above
            } elseif ($status === 'bolos') {
                $stats['bolos']++;
            } elseif ($status === 'sakit') {
                $stats['sakit']++;
            } elseif ($status === 'izin') {
                $stats['izin']++;
            } else {
                $stats['tidak_hadir']++;
            }
            
            $finalData[] = [
                'tanggal' => $date,
                'jam_masuk' => $jam_masuk,
                'jam_keluar' => $jam_keluar,
                'status' => $status,
            ];
        }

        return view('gurubk/presensi_detail', [
            'siswa' => $siswa,
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir,
            'presensi' => array_reverse($finalData), // Show newest first
            'stats' => $stats,
            'batasMasuk' => $batasMasuk
        ]);
    }
}
