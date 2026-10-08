<?php

if (!function_exists('hitung_poin_santri')) {
    /**
     * Hitung Poin Santri (Saldo Awal 100 per semester)
     * 
     * @param int $id_siswa
     * @param int $id_tahun_ajaran
     * @return array
     */
    function hitung_poin_santri($id_siswa, $id_tahun_ajaran)
    {
        $db = \Config\Database::connect();
        
        if ($id_tahun_ajaran <= 0) {
            $ta = $db->table('tb_tahun_ajaran')->where('is_active', 1)->get()->getRowArray();
            $id_tahun_ajaran = $ta ? $ta['id'] : 1;
        } else {
            $ta = $db->table('tb_tahun_ajaran')->where('id', $id_tahun_ajaran)->get()->getRowArray();
        }
        
        $taMulai = (isset($ta) && isset($ta['tanggal_mulai'])) ? $ta['tanggal_mulai'] : '2000-01-01';
        $taSelesai = (isset($ta) && isset($ta['tanggal_selesai'])) ? $ta['tanggal_selesai'] : date('Y-12-31');
        
        // Dapatkan data siswa untuk mengecek tanggal dibuat
        $siswaData = $db->table('tb_siswa')->where('id', $id_siswa)->get()->getRowArray();
        $siswaCreatedAt = $siswaData ? date('Y-m-d', strtotime($siswaData['created_at'])) : '2000-01-01';
        
        // Mulai hitung hari sekolah sejak awal semester ATAU sejak siswa terdaftar (mana yang lebih baru)
        $taMulaiSiswa = max($taMulai, $siswaCreatedAt);

        // 1. Hitung total poin pelanggaran MANUAL (pengurangan)
        $pelanggaran = $db->table('tb_pelanggaran_siswa')
                          ->selectSum('tb_kategori_pelanggaran.poin', 'total_pelanggaran')
                          ->join('tb_kategori_pelanggaran', 'tb_kategori_pelanggaran.id = tb_pelanggaran_siswa.id_kategori')
                          ->where('tb_pelanggaran_siswa.id_siswa', $id_siswa)
                          ->where('tb_pelanggaran_siswa.id_tahun_ajaran', $id_tahun_ajaran)
                          ->get()->getRowArray();
                          
        $total_pelanggaran = (int) ($pelanggaran['total_pelanggaran'] ?? 0);
        
        // 2. Hitung total poin penghargaan (penambahan)
        $penghargaan = $db->table('tb_penghargaan_siswa')
                          ->selectSum('tb_kategori_penghargaan.poin', 'total_penghargaan')
                          ->join('tb_kategori_penghargaan', 'tb_kategori_penghargaan.id = tb_penghargaan_siswa.id_kategori_penghargaan')
                          ->where('tb_penghargaan_siswa.id_siswa', $id_siswa)
                          ->where('tb_penghargaan_siswa.id_tahun_ajaran', $id_tahun_ajaran)
                          ->get()->getRowArray();
                          
        $total_penghargaan = (int) ($penghargaan['total_penghargaan'] ?? 0);
        
        // 3. Kalkulasi Otomatis Presensi Harian (Alpa, Bolos, Terlambat)
        $pengaturan = $db->table('tb_pengaturan_presensi')->get()->getRowArray();
        $pAlpa = (int) ($pengaturan['poin_alpa'] ?? 3);
        $pBolos = (int) ($pengaturan['poin_bolos'] ?? 2);
        $pTerlambat = (int) ($pengaturan['poin_terlambat'] ?? 1);
        $pAlpaSholat = (int) ($pengaturan['poin_alpa_sholat'] ?? 2);
        $pAlpaKegiatan = (int) ($pengaturan['poin_alpa_kegiatan'] ?? 2);
        $batasMasuk = $pengaturan['jam_masuk'] ?? '07:00:00';
        
        $endDateStr = date('Y-m-d'); // Dihitung sampai hari ini
        $currentTimeStr = date('H:i:s');
        $jamPulang = $pengaturan['jam_pulang'] ?? '15:00:00';
        
        $qHariAktif = $db->query("
            SELECT COUNT(DISTINCT tanggal) as total 
            FROM tb_presensi_siswa 
            WHERE id_tahun_ajaran = ? 
              AND tanggal >= ? 
              AND status NOT IN ('sakit', 'izin')
              AND (tanggal < ? OR (tanggal = ? AND ? >= ?))
        ", [$id_tahun_ajaran, $taMulaiSiswa, $endDateStr, $endDateStr, $currentTimeStr, $jamPulang])->getRowArray();
        $totalSchoolDays = (int) ($qHariAktif['total'] ?? 0);
        
        // Hitung realisasi presensi harian siswa
        $presensiSiswa = $db->table('tb_presensi_siswa')
                            ->where('id_siswa', $id_siswa)
                            ->where('id_tahun_ajaran', $id_tahun_ajaran)
                            ->where('tanggal >=', $taMulaiSiswa)
                            ->where('tanggal <=', $taSelesai)
                            ->get()->getResultArray();
                            
        $cntHadir = 0;
        $cntSakit = 0;
        $cntIzin = 0;
        $cntBolos = 0;
        $cntTerlambat = 0;
        foreach ($presensiSiswa as $p) {
            $status = $p['status'];
            $jam_masuk = $p['jam_masuk'];
            
            if (in_array($status, ['hadir', 'terlambat'])) {
                $cntHadir++;
                if ($jam_masuk !== '00:00:00' && $jam_masuk > $batasMasuk) {
                    $cntTerlambat++;
                }
            } elseif ($status === 'sakit') {
                $cntSakit++;
            } elseif ($status === 'izin') {
                $cntIzin++;
            } elseif ($status === 'bolos') {
                $cntBolos++;
            }
        }
        
        $cntAlpa = $totalSchoolDays - ($cntHadir + $cntSakit + $cntIzin + $cntBolos);
        if ($cntAlpa < 0) $cntAlpa = 0;
        
        $poin_minus_presensi = ($cntAlpa * $pAlpa) + ($cntBolos * $pBolos) + ($cntTerlambat * $pTerlambat);
        
        // 4. Kalkulasi Otomatis Presensi Sholat Wajib
        $sholatAgendas = $db->table('tb_agenda_ibadah')->where('kategori', 'sholat')->get()->getResultArray();
        $sholatIds = array_column($sholatAgendas, 'id');
        $cntAlpaSholat = 0;
        if (!empty($sholatIds)) {
            // Hitung total sesi sholat yang benar-benar ada rekamannya (bukan dikali rata)
            $sholatIdString = implode(',', $sholatIds);
            $qTotalSesiSholat = $db->query("
                SELECT COUNT(DISTINCT CONCAT(a.tanggal, '_', a.id_agenda)) as total 
                FROM tb_absensi_agenda a
                JOIN tb_agenda_ibadah i ON i.id = a.id_agenda
                WHERE a.id_tahun_ajaran = ? AND a.tanggal >= ? AND a.tanggal <= ? AND a.id_agenda IN ($sholatIdString)
                AND (a.tanggal < ? OR (a.tanggal = ? AND i.jam_selesai <= ?))
            ", [$id_tahun_ajaran, $taMulaiSiswa, $endDateStr, $endDateStr, $endDateStr, $currentTimeStr])->getRowArray();
            $totalSholatAgenda = (int) ($qTotalSesiSholat['total'] ?? 0);
            
            $hadirSholat = $db->table('tb_absensi_agenda')
                              ->where('id_siswa', $id_siswa)
                              ->where('id_tahun_ajaran', $id_tahun_ajaran)
                              ->where('status', 'hadir')
                              ->where('tanggal <=', $endDateStr)
                              ->where('tanggal >=', $taMulaiSiswa)
                              ->whereIn('id_agenda', $sholatIds)
                              ->countAllResults();
                              
            $sakitSholatSlots = $cntSakit * count($sholatIds);
            $izinSholatSlots = $cntIzin * count($sholatIds);
            
            // dispensasi haid (tb_dispensasi_agenda)
            $dispenQuery = $db->table('tb_dispensasi_agenda')
                             ->where('id_siswa', $id_siswa)
                             ->where('tanggal_mulai <=', $endDateStr)
                             ->where('tanggal_selesai >=', $taMulaiSiswa)
                             ->get()->getResultArray();
            $dispenSholatSlots = 0;
            foreach ($dispenQuery as $disp) {
                // Ensure date ranges overlap correctly
                $dispStart = max($disp['tanggal_mulai'], $taMulaiSiswa);
                $qDispDays = $db->query("SELECT COUNT(DISTINCT tanggal) as t FROM tb_absensi_agenda WHERE id_tahun_ajaran = ? AND tanggal >= ? AND tanggal <= ? AND id_agenda IN ($sholatIdString)", [$id_tahun_ajaran, $dispStart, $disp['tanggal_selesai']])->getRowArray();
                $dispenSholatSlots += (($qDispDays['t'] ?? 0) * count($sholatIds));
            }
            
            $cntAlpaSholat = $totalSholatAgenda - ($hadirSholat + $sakitSholatSlots + $izinSholatSlots + $dispenSholatSlots);
            if ($cntAlpaSholat < 0) $cntAlpaSholat = 0;
        }
        
        // 5. Kalkulasi Otomatis Presensi Kegiatan Agenda
        $kegiatanAgendas = $db->table('tb_agenda_ibadah')->where('kategori', 'kegiatan')->get()->getResultArray();
        $kegiatanIds = array_column($kegiatanAgendas, 'id');
        $cntAlpaKegiatan = 0;
        if (!empty($kegiatanIds)) {
            // Hitung total sesi kegiatan yang benar-benar dilaksanakan
            $kegiatanIdString = implode(',', $kegiatanIds);
            $qTotalSesiKegiatan = $db->query("
                SELECT COUNT(DISTINCT CONCAT(a.tanggal, '_', a.id_agenda)) as total 
                FROM tb_absensi_agenda a
                JOIN tb_agenda_ibadah i ON i.id = a.id_agenda
                WHERE a.id_tahun_ajaran = ? AND a.tanggal >= ? AND a.tanggal <= ? AND a.id_agenda IN ($kegiatanIdString)
                AND (a.tanggal < ? OR (a.tanggal = ? AND i.jam_selesai <= ?))
            ", [$id_tahun_ajaran, $taMulaiSiswa, $endDateStr, $endDateStr, $endDateStr, $currentTimeStr])->getRowArray();
            $totalKegiatanAgenda = (int) ($qTotalSesiKegiatan['total'] ?? 0);
            
            $hadirKegiatan = $db->table('tb_absensi_agenda')
                                ->where('id_siswa', $id_siswa)
                                ->where('id_tahun_ajaran', $id_tahun_ajaran)
                                ->where('status', 'hadir')
                                ->where('tanggal <=', $endDateStr)
                                ->where('tanggal >=', $taMulaiSiswa)
                                ->whereIn('id_agenda', $kegiatanIds)
                                ->countAllResults();
                                
            $sakitKegiatanSlots = $cntSakit * count($kegiatanIds);
            $izinKegiatanSlots = $cntIzin * count($kegiatanIds);
            
            $dispenKegiatanSlots = 0;
            foreach ($dispenQuery as $disp) {
                $dispStart = max($disp['tanggal_mulai'], $taMulaiSiswa);
                $qDispDays = $db->query("SELECT COUNT(DISTINCT tanggal) as t FROM tb_absensi_agenda WHERE id_tahun_ajaran = ? AND tanggal >= ? AND tanggal <= ? AND id_agenda IN (SELECT id FROM tb_agenda_ibadah WHERE kategori = 'kegiatan')", [$id_tahun_ajaran, $dispStart, $disp['tanggal_selesai']])->getRowArray();
                $dispenKegiatanSlots += (($qDispDays['t'] ?? 0) * count($kegiatanIds));
            }
            
            $cntAlpaKegiatan = $totalKegiatanAgenda - ($hadirKegiatan + $sakitKegiatanSlots + $izinKegiatanSlots + $dispenKegiatanSlots);
            if ($cntAlpaKegiatan < 0) $cntAlpaKegiatan = 0;
        }
        
        $poin_minus_agenda = 0;
        if (($pengaturan['is_mesin_sholat_active'] ?? 1) == 1) {
            $poin_minus_agenda += ($cntAlpaSholat * $pAlpaSholat);
        }
        if (($pengaturan['is_mesin_kegiatan_active'] ?? 1) == 1) {
            $poin_minus_agenda += ($cntAlpaKegiatan * $pAlpaKegiatan);
        }
        
        // 6. Kalkulasi Otomatis Presensi Pelajaran (Kelas)
        $pAlpaPelajaran = (int) ($pengaturan['poin_alpa_pelajaran'] ?? 1);
        $poin_minus_pelajaran = 0;
        $cntAlpaPelajaran = 0;
        
        if (($pengaturan['is_mesin_pelajaran_active'] ?? 1) == 1) {
            $cntAlpaPelajaran = $db->table('tb_absensi_pelajaran')
                                   ->where('id_siswa', $id_siswa)
                                   ->where('id_tahun_ajaran', $id_tahun_ajaran)
                                   ->where('status', 'Alpa')
                                   ->countAllResults();
            $poin_minus_pelajaran = $cntAlpaPelajaran * $pAlpaPelajaran;
        }
        
        if (($pengaturan['is_mesin_akademik_active'] ?? 1) == 0) {
            $poin_minus_presensi = 0;
        }
        
        // Saldo awal 100
        $saldo_awal = 100;
        
        // Poin akhir
        $total_minus = $total_pelanggaran + $poin_minus_presensi + $poin_minus_agenda + $poin_minus_pelajaran;
        $poin_akhir = $saldo_awal - $total_minus + $total_penghargaan;
        
        return [
            'saldo_awal' => $saldo_awal,
            'total_pelanggaran_manual' => $total_pelanggaran,
            'total_pelanggaran_presensi' => $poin_minus_presensi,
            'total_pelanggaran_agenda' => $poin_minus_agenda,
            'total_pelanggaran_pelajaran' => $poin_minus_pelajaran,
            'total_pelanggaran' => $total_minus,
            'total_penghargaan' => $total_penghargaan,
            'poin_akhir' => $poin_akhir,
            'stats_presensi' => [
                'alpa' => $cntAlpa,
                'bolos' => $cntBolos,
                'terlambat' => $cntTerlambat,
            ],
            'stats_agenda' => [
                'alpa_sholat' => $cntAlpaSholat,
                'alpa_kegiatan' => $cntAlpaKegiatan
            ],
            'stats_pelajaran' => [
                'alpa' => $cntAlpaPelajaran
            ]
        ];
    }
}
