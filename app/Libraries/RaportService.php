<?php

namespace App\Libraries;

class RaportService
{
    public static function getRaportData($id_siswa, $tahun_ajaran_data = null)
    {
        $db = \Config\Database::connect();
        helper('poin');
        
        $tahun_aktif = $tahun_ajaran_data ? $tahun_ajaran_data : get_tahun_aktif();
        
        if (!$tahun_aktif) return null;
        
        $siswa = $db->table('tb_siswa')
                    ->select('tb_siswa.*, k.nama_kelas, k.tingkat')
                    ->join('tb_kelas k', 'tb_siswa.id_kelas = k.id', 'left')
                    ->where('tb_siswa.id', $id_siswa)
                    ->get()->getRowArray();
                    
        if (!$siswa) return null;

        // Ambil Semua Mapel yang dipelajari di kelas ini berdasarkan jadwal
        $jadwal = $db->query("
            SELECT id_mapel FROM tb_jadwal_mengajar 
            WHERE id_tahun_ajaran = ? AND FIND_IN_SET(?, id_kelas)
        ", [$tahun_aktif['id'], $siswa['id_kelas']])->getResultArray();

        $mapel_ids = [];
        foreach ($jadwal as $j) {
            $ids = explode(',', $j['id_mapel']);
            foreach ($ids as $id) {
                if (!empty($id) && !in_array($id, $mapel_ids)) {
                    $mapel_ids[] = $id;
                }
            }
        }

        $rekap_nilai = [];
        if (!empty($mapel_ids)) {
            $mapelList = $db->table('tb_mata_pelajaran')
                ->select('tb_mata_pelajaran.*, b.nama_bidang')
                ->join('tb_bidang_ilmu b', 'tb_mata_pelajaran.id_bidang_ilmu = b.id', 'left')
                ->whereIn('tb_mata_pelajaran.id', $mapel_ids)
                ->where('is_tampil_rapor', 1)
                ->orderBy('nama_mapel', 'ASC')
                ->get()->getResultArray();
            foreach ($mapelList as $m) {
                $nama_mapel = $m['nama_bidang'] ? $m['nama_mapel'] . ' (' . $m['nama_bidang'] . ')' : $m['nama_mapel'];
                $rekap_nilai[$nama_mapel] = [
                    'kkm' => $m['kkm'] ?? 75,
                    'nama_mapel_arab' => $m['nama_mapel_arab'] ?? '',
                    'Kuis' => 0,
                    'UAS' => 0,
                    'asli' => $m['nama_mapel'] // store original just in case
                ];
            }
        }

        // Ambil Nilai per Mapel yang sudah diinput
        $nilai = $db->query("
            SELECT m.nama_mapel, m.nama_mapel_arab, m.kkm, b.nama_bidang, n.jenis_nilai, n.nilai 
            FROM tb_nilai_siswa n
            JOIN tb_mata_pelajaran m ON n.id_mapel = m.id
            LEFT JOIN tb_bidang_ilmu b ON m.id_bidang_ilmu = b.id
            WHERE n.id_siswa = ? AND n.tahun_ajaran = ? AND n.semester = ?
        ", [$id_siswa, $tahun_aktif['nama_tahun'], $tahun_aktif['semester']])->getResultArray();

        foreach ($nilai as $n) {
            $nama_mapel = $n['nama_bidang'] ? $n['nama_mapel'] . ' (' . $n['nama_bidang'] . ')' : $n['nama_mapel'];
            // Walaupun mapel belum dijadwalkan, kalau ada nilainya tetap ditampilkan
            if (!isset($rekap_nilai[$nama_mapel])) {
                $rekap_nilai[$nama_mapel] = [
                    'kkm' => $n['kkm'] ?? 75,
                    'nama_mapel_arab' => $n['nama_mapel_arab'] ?? '',
                    'Kuis' => 0, 'UAS' => 0,
                    'asli' => $n['nama_mapel']
                ];
            }
            $rekap_nilai[$nama_mapel]['kkm'] = $n['kkm'] ?? 75;
            $rekap_nilai[$nama_mapel]['nama_mapel_arab'] = $n['nama_mapel_arab'] ?? '';
            $rekap_nilai[$nama_mapel][$n['jenis_nilai']] = $n['nilai'];
        }

        // Ambil Presensi BK
        $presensi = $db->query("
            SELECT status, COUNT(id) as total 
            FROM tb_presensi_siswa 
            WHERE id_siswa = ? AND id_tahun_ajaran = ?
            GROUP BY status
        ", [$id_siswa, $tahun_aktif['id']])->getResultArray();

        $rekap_presensi = ['Hadir' => 0, 'Sakit' => 0, 'Izin' => 0, 'Alpha' => 0];
        foreach ($presensi as $p) {
            $status = ucfirst(strtolower($p['status']));
            if ($status === 'Alpa' || $status === 'Alpha') $status = 'Alpha';
            
            if (isset($rekap_presensi[$status])) {
                $rekap_presensi[$status] = $p['total'];
            }
        }

        // Ambil Catatan
        $catatan = $db->table('tb_catatan_wali_kelas')
                      ->where('id_siswa', $id_siswa)
                      ->where('id_tahun_ajaran', $tahun_aktif['id'])
                      ->get()->getRowArray();
                      
        // Hitung Poin Santri
        $poin = hitung_poin_santri($id_siswa, $tahun_aktif['id']);

        // Ambil Data Hafalan Siswa
        $hafalanModel = new \App\Models\HafalanModel();
        $hafalan_records = $hafalanModel->getHafalanSiswa($id_siswa);

        // Kelompokkan Hafalan per Bagian (Statistik)
        $statistik_hafalan = [];
        foreach ($hafalan_records as $h) {
            $nama_bagian = $h['nama_bagian'] ?? 'Lainnya';
            if (!isset($statistik_hafalan[$nama_bagian])) {
                $statistik_hafalan[$nama_bagian] = [
                    'nama_bagian' => $nama_bagian,
                    'total_satuan_kecil' => $h['total_satuan_kecil'],
                    'setoran_terakhir' => $h['tanggal'],
                    'capaian_terakhir' => $h['satuan_akhir'],
                    'total_setoran' => 0
                ];
            }
            $statistik_hafalan[$nama_bagian]['total_setoran']++;
        }
        
        $pengaturanModel = new \App\Models\PengaturanRaporModel();
        $pengaturan = $pengaturanModel->getPengaturan();

        // Ambil Ujian Khusus
        $ujian_khusus_raw = $db->query("
            SELECT u.nama_ujian, u.nama_ujian_arab, u.kategori_ujian, u.kkm, n.nilai 
            FROM tb_nilai_ujian_khusus n
            JOIN tb_jadwal_ujian_khusus j ON n.id_jadwal_ujian = j.id
            JOIN tb_master_ujian_khusus u ON j.id_ujian = u.id
            WHERE n.id_siswa = ? AND n.tahun_ajaran = ? AND n.semester = ?
            ORDER BY u.kategori_ujian ASC, u.nama_ujian ASC
        ", [$id_siswa, $tahun_aktif['nama_tahun'], $tahun_aktif['semester']])->getResultArray();
        
        $ujian_lisan = [];
        $ujian_praktek = [];
        $ujian_lainnya = [];
        
        foreach ($ujian_khusus_raw as $uk) {
            if ($uk['kategori_ujian'] === 'Lisan') {
                $ujian_lisan[] = $uk;
            } elseif ($uk['kategori_ujian'] === 'Praktek') {
                $ujian_praktek[] = $uk;
            } else {
                $ujian_lainnya[] = $uk;
            }
        }

        // --- HITUNG PERINGKAT KELAS ---
        $all_siswa = $db->table('tb_siswa')->select('id')->where('id_kelas', $siswa['id_kelas'])->get()->getResultArray();
        $rankings = [];
        $total_nilai_current_siswa = 0;
        foreach ($all_siswa as $s) {
            $sid = $s['id'];
            $poin_s = hitung_poin_santri($sid, $tahun_aktif['id']);
            $poin_val = min(max($poin_s['poin_akhir'], 0), 100);
            
            $n_siswa = $db->query("
                SELECT n.id_mapel, n.jenis_nilai, n.nilai 
                FROM tb_nilai_siswa n
                WHERE n.id_siswa = ? AND n.tahun_ajaran = ? AND n.semester = ?
            ", [$sid, $tahun_aktif['nama_tahun'], $tahun_aktif['semester']])->getResultArray();
            
            $mapel_rekap = [];
            foreach ($n_siswa as $ns) {
                if (!isset($mapel_rekap[$ns['id_mapel']])) {
                    $mapel_rekap[$ns['id_mapel']] = ['Kuis' => 0, 'UAS' => 0];
                }
                $mapel_rekap[$ns['id_mapel']][$ns['jenis_nilai']] = $ns['nilai'];
            }
            
            $total_n = 0;
            $b_k = $pengaturan['bobot_kuis'] / 100;
            $b_u = $pengaturan['bobot_uas'] / 100;
            $b_p = $pengaturan['bobot_poin'] / 100;
            
            foreach ($mapel_rekap as $mr) {
                $kuis = $mr['Kuis'] ?? 0;
                $uas = $mr['UAS'] ?? 0;
                $total_n += ($kuis * $b_k) + ($uas * $b_u) + ($poin_val * $b_p);
            }
            
            // Tambahkan Total Ujian Khusus
            $n_ujian = $db->query("
                SELECT SUM(n.nilai) as tot
                FROM tb_nilai_ujian_khusus n
                WHERE n.id_siswa = ? AND n.tahun_ajaran = ? AND n.semester = ?
            ", [$sid, $tahun_aktif['nama_tahun'], $tahun_aktif['semester']])->getRowArray();
            
            $total_n += ($n_ujian && $n_ujian['tot']) ? $n_ujian['tot'] : 0;
            
            $rankings[$sid] = $total_n;
            if ($sid == $id_siswa) {
                $total_nilai_current_siswa = $total_n;
            }
        }
        
        arsort($rankings);
        $peringkat = 1;
        $rank = 0;
        foreach ($rankings as $sid => $tot) {
            if ($sid == $id_siswa) {
                $rank = $peringkat;
                break;
            }
            $peringkat++;
        }
        $total_siswa_kelas = count($all_siswa);

        return [
            'siswa' => $siswa,
            'tahun_aktif' => $tahun_aktif,
            'rekap_nilai' => $rekap_nilai,
            'rekap_presensi' => $rekap_presensi,
            'catatan' => $catatan ? $catatan['catatan'] : '',
            'poin' => $poin,
            'statistik_hafalan' => $statistik_hafalan,
            'pengaturan_rapor' => $pengaturan,
            'ujian_lisan' => $ujian_lisan,
            'ujian_praktek' => $ujian_praktek,
            'ujian_lainnya' => $ujian_lainnya,
            'peringkat' => $rank,
            'total_siswa_kelas' => $total_siswa_kelas,
            'total_nilai_akhir' => $total_nilai_current_siswa
        ];
    }
}
