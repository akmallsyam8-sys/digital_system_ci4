<?php
namespace App\Controllers\Guru;
use App\Controllers\BaseController;

class Absensi extends \App\Controllers\Guru {
    public function index() {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }
        $db = \Config\Database::connect();
        $id_guru = session()->get('id');
        $tahun_aktif = get_tahun_aktif();
        
        $jadwal = [];
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
        $hari_ini = $this->getHariIndonesia(date('l', strtotime($tanggal)));
        if ($tahun_aktif) {
            $jadwal = $db->query("
                SELECT j.*, 
                       (SELECT GROUP_CONCAT(m.nama_mapel SEPARATOR ' & ') FROM tb_mata_pelajaran m WHERE FIND_IN_SET(m.id, j.id_mapel)) as nama_mapel,
                       (SELECT GROUP_CONCAT(k.nama_kelas SEPARATOR ', ') FROM tb_kelas k WHERE FIND_IN_SET(k.id, j.id_kelas)) as nama_kelas
                FROM tb_jadwal_mengajar j
                WHERE (FIND_IN_SET(?, j.id_guru) OR j.id_guru = ?) AND j.id_tahun_ajaran = ?
                ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), j.jam_mulai ASC
            ", [$id_guru, $id_guru, $tahun_aktif['id']])->getResultArray();
        }

        // Tidak perlu grouping manual lagi, karena mapel dan kelas sudah tergabung dalam 1 row jadwal
        return view('guru/absensi', ['jadwal' => $jadwal, 'tahun_aktif' => $tahun_aktif, 'hari_ini' => $hari_ini, 'tanggal' => $tanggal]);
    }

    public function input($id) {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }
        $db = \Config\Database::connect();
        $id_guru = session()->get('id');
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');

        // Verifikasi jadwal milik guru ini
        $jadwal = $db->query("
            SELECT j.*, 
                   (SELECT GROUP_CONCAT(m.nama_mapel SEPARATOR ' & ') FROM tb_mata_pelajaran m WHERE FIND_IN_SET(m.id, j.id_mapel)) as nama_mapel,
                   (SELECT GROUP_CONCAT(k.nama_kelas SEPARATOR ', ') FROM tb_kelas k WHERE FIND_IN_SET(k.id, j.id_kelas)) as nama_kelas
            FROM tb_jadwal_mengajar j
            WHERE j.id = ? AND (FIND_IN_SET(?, j.id_guru) OR j.id_guru = ?)
        ", [$id, $id_guru, $id_guru])->getRowArray();
        
        if (!$jadwal) return redirect()->to('/guru/absensi')->with('error', 'Jadwal tidak ditemukan.');

        $jadwal['ids'] = $id;

        // Ambil semua siswa dari seluruh id_kelas yang ada di jadwal ini
        $id_kelas_arr = explode(',', $jadwal['id_kelas']);
        $siswa = $db->table('tb_siswa')
                    ->select('tb_siswa.*, k.nama_kelas as kelas_siswa')
                    ->join('tb_kelas k', 'tb_siswa.id_kelas = k.id')
                    ->whereIn('tb_siswa.id_kelas', $id_kelas_arr)
                    ->orderBy('tb_siswa.id_kelas', 'ASC')
                    ->orderBy('tb_siswa.nama', 'ASC')
                    ->get()->getResultArray();
        
        $pengaturan = $db->table('tb_pengaturan_presensi')->get()->getRowArray();
        $default_absensi = $pengaturan ? ($pengaturan['default_absensi_pelajaran'] ?? 'Hadir') : 'Hadir';

        // Ambil data absensi harian dari tabel tb_presensi_siswa (sinkronisasi BK)
        foreach($siswa as &$s) {
            $cek_bk = $db->table('tb_presensi_siswa')
                          ->where('id_siswa', $s['id'])
                          ->where('tanggal', $tanggal)
                          ->get()->getRowArray();
                          
            $cek_pelajaran = $db->table('tb_absensi_pelajaran')
                               ->where('id_siswa', $s['id'])
                               ->where('id_jadwal', $id)
                               ->where('tanggal', $tanggal)
                               ->get()->getRowArray();

            $is_locked = false;
            $status_bk = null;
            if ($cek_bk && in_array(strtolower($cek_bk['status']), ['izin', 'sakit', 'pulang'])) {
                $status_bk = ucfirst(strtolower($cek_bk['status']));
                $is_locked = true;
            } elseif (in_array(strtolower($s['status_absen']), ['izin', 'sakit', 'pulang'])) {
                $status_bk = ucfirst(strtolower($s['status_absen']));
                $is_locked = true;
            }

            if ($cek_pelajaran) {
                // Sudah diabsen guru hari ini
                $s['status_pelajaran'] = $cek_pelajaran['status'];
                $s['catatan'] = $cek_pelajaran['catatan'];
            } else {
                // Belum diabsen guru
                if ($status_bk) {
                    $s['status_pelajaran'] = $status_bk;
                } else {
                    $s['status_pelajaran'] = ($default_absensi === 'Kosong') ? '' : $default_absensi;
                }
                $s['catatan'] = '';
            }
            
            // Kunci jika dari BK statusnya Izin/Sakit/Pulang, supaya guru tidak sembarangan mengubah jadi Hadir
            $s['is_locked'] = $is_locked;
        }

        return view('guru/absensi_input', ['jadwal' => $jadwal, 'siswa' => $siswa, 'tanggal' => $tanggal]);
    }

    public function save() {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }
        $db = \Config\Database::connect();
        $id_jadwal = $this->request->getPost('ids');
        $tanggal = $this->request->getPost('tanggal');
        $status_arr = $this->request->getPost('status');
        $catatan_arr = $this->request->getPost('catatan');
        
        $tahun_aktif = get_tahun_aktif();

        foreach ($status_arr as $id_siswa => $status) {
            $catatan = $catatan_arr[$id_siswa] ?? '';
            
                $cek = $db->table('tb_absensi_pelajaran')
                          ->where('id_siswa', $id_siswa)
                          ->where('id_jadwal', $id_jadwal)
                          ->where('tanggal', $tanggal)
                          ->get()->getRowArray();

                if ($cek) {
                    $db->table('tb_absensi_pelajaran')->where('id', $cek['id'])->update([
                        'status' => $status,
                        'catatan' => $catatan
                    ]);
                } else {
                    $db->table('tb_absensi_pelajaran')->insert([
                        'id_jadwal' => $id_jadwal,
                        'id_siswa' => $id_siswa,
                        'id_tahun_ajaran' => $tahun_aktif['id'],
                        'tanggal' => $tanggal,
                        'status' => $status,
                        'catatan' => $catatan
                    ]);
                }
            }

        return redirect()->to('/guru/absensi')->with('success', 'Kehadiran berhasil disimpan.');
    }

    private function getHariIndonesia($englishDay) {
        $hari = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
        ];
        return $hari[$englishDay] ?? $englishDay;
    }

    public function rekap() {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }
        $db = \Config\Database::connect();
        $id_guru = session()->get('id');
        $tahun_aktif = get_tahun_aktif();

        if (!$tahun_aktif) {
            return view('guru/absensi_rekap', [
                'tahun_aktif' => null, 
                'filterKelasMapel' => [], 
                'jadwalSummary' => [],
                'rekap' => [],
                'selectedJadwal' => null
            ]);
        }

        // Ambil daftar sesi KBM yang diampu guru ini (untuk overview dan filter jadwal)
        $jadwal_summary = $db->query("
            SELECT j.id, j.hari, j.jam_mulai, j.jam_selesai, j.sesi_waktu, j.id_mapel, j.id_kelas,
                   (SELECT GROUP_CONCAT(m.nama_mapel SEPARATOR ' & ') FROM tb_mata_pelajaran m WHERE FIND_IN_SET(m.id, REPLACE(j.id_mapel, ' ', ''))) as nama_mapel,
                   (SELECT GROUP_CONCAT(k.nama_kelas SEPARATOR ', ') FROM tb_kelas k WHERE FIND_IN_SET(k.id, REPLACE(j.id_kelas, ' ', ''))) as nama_kelas,
                   (SELECT COUNT(DISTINCT a.tanggal) FROM tb_absensi_pelajaran a WHERE a.id_jadwal = j.id AND a.id_tahun_ajaran = ?) as total_pertemuan,
                   (SELECT MAX(a.tanggal) FROM tb_absensi_pelajaran a WHERE a.id_jadwal = j.id AND a.id_tahun_ajaran = ?) as tgl_terakhir
            FROM tb_jadwal_mengajar j
            WHERE (FIND_IN_SET(?, REPLACE(j.id_guru, ' ', '')) OR j.id_guru = ?)
              AND j.id_tahun_ajaran = ?
            ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), j.jam_mulai ASC
        ", [$tahun_aktif['id'], $tahun_aktif['id'], $id_guru, $id_guru, $tahun_aktif['id']])->getResultArray();

        // Ambil kelas dan mapel unik yang diajar oleh guru ini (untuk filter kelas & mapel)
        $jadwal = $db->query("
            SELECT DISTINCT k.id as id_kelas, m.id as id_mapel, k.nama_kelas, m.nama_mapel 
            FROM tb_jadwal_mengajar j
            JOIN tb_kelas k ON FIND_IN_SET(k.id, REPLACE(j.id_kelas, ' ', ''))
            JOIN tb_mata_pelajaran m ON FIND_IN_SET(m.id, REPLACE(j.id_mapel, ' ', ''))
            WHERE (FIND_IN_SET(?, REPLACE(j.id_guru, ' ', '')) OR j.id_guru = ?) AND j.id_tahun_ajaran = ?
            ORDER BY k.nama_kelas ASC, m.nama_mapel ASC
        ", [$id_guru, $id_guru, $tahun_aktif['id']])->getResultArray();

        $id_jadwal = $this->request->getGet('id_jadwal') ?? '';
        $id_kelas = $this->request->getGet('id_kelas') ?? '';
        $id_mapel = $this->request->getGet('id_mapel') ?? '';

        $rekap = [];
        $selectedJadwal = null;
        $total_pertemuan = 0;

        // Jika filter jadwal spesifik dipilih
        if (!empty($id_jadwal)) {
            $selectedJadwal = $db->query("
                SELECT j.*,
                       (SELECT GROUP_CONCAT(m.nama_mapel SEPARATOR ' & ') FROM tb_mata_pelajaran m WHERE FIND_IN_SET(m.id, REPLACE(j.id_mapel, ' ', ''))) as nama_mapel,
                       (SELECT GROUP_CONCAT(k.nama_kelas SEPARATOR ', ') FROM tb_kelas k WHERE FIND_IN_SET(k.id, REPLACE(j.id_kelas, ' ', ''))) as nama_kelas
                FROM tb_jadwal_mengajar j
                WHERE j.id = ? AND (FIND_IN_SET(?, REPLACE(j.id_guru, ' ', '')) OR j.id_guru = ?) AND j.id_tahun_ajaran = ?
            ", [$id_jadwal, $id_guru, $id_guru, $tahun_aktif['id']])->getRowArray();

            if ($selectedJadwal) {
                $id_kelas_arr = array_map('trim', explode(',', $selectedJadwal['id_kelas']));
                
                // Ambil seluruh santri dari kelas-kelas di jadwal ini
                $siswa = $db->table('tb_siswa')
                            ->select('tb_siswa.*, k.nama_kelas')
                            ->join('tb_kelas k', 'tb_siswa.id_kelas = k.id', 'left')
                            ->whereIn('tb_siswa.id_kelas', $id_kelas_arr)
                            ->orderBy('tb_siswa.nama', 'ASC')
                            ->get()->getResultArray();

                // Hitung total pertemuan
                $tp_row = $db->query("
                    SELECT COUNT(DISTINCT tanggal) as total
                    FROM tb_absensi_pelajaran
                    WHERE id_jadwal = ? AND id_tahun_ajaran = ?
                ", [$id_jadwal, $tahun_aktif['id']])->getRow();
                $total_pertemuan = $tp_row ? (int)$tp_row->total : 0;

                // Ambil statistik absensi
                $absensi_counts = $db->query("
                    SELECT id_siswa, status, COUNT(*) as total
                    FROM tb_absensi_pelajaran
                    WHERE id_jadwal = ? AND id_tahun_ajaran = ?
                    GROUP BY id_siswa, status
                ", [$id_jadwal, $tahun_aktif['id']])->getResultArray();

                $counts_by_siswa = [];
                foreach ($absensi_counts as $ac) {
                    if (!isset($counts_by_siswa[$ac['id_siswa']])) {
                        $counts_by_siswa[$ac['id_siswa']] = [];
                    }
                    $counts_by_siswa[$ac['id_siswa']][$ac['status']] = (int)$ac['total'];
                }

                foreach ($siswa as $s) {
                    $c = $counts_by_siswa[$s['id']] ?? [];
                    $hadir = $c['Hadir'] ?? 0;
                    $izin = $c['Izin'] ?? 0;
                    $sakit = $c['Sakit'] ?? 0;
                    $alpa = $c['Alpa'] ?? 0;
                    $bolos = $c['Bolos'] ?? 0;

                    $persentase = 0;
                    if ($total_pertemuan > 0) {
                        $persentase = round(($hadir / $total_pertemuan) * 100);
                        if ($persentase > 100) $persentase = 100;
                    }

                    $rekap[] = [
                        'id_siswa' => $s['id'],
                        'nis' => $s['nis'],
                        'nama' => $s['nama'],
                        'nama_kelas' => $s['nama_kelas'] ?? '-',
                        'hadir' => $hadir,
                        'izin' => $izin,
                        'sakit' => $sakit,
                        'alpa' => $alpa,
                        'bolos' => $bolos,
                        'persentase' => $persentase
                    ];
                }
            }
        } elseif (!empty($id_kelas) && !empty($id_mapel)) {
            // Filter via Kelas & Mapel
            // Cari jadwal yang cocok
            $jadwal_ids_query = $db->query("
                SELECT id, id_kelas FROM tb_jadwal_mengajar 
                WHERE (FIND_IN_SET(?, REPLACE(id_guru, ' ', '')) OR id_guru = ?) 
                  AND FIND_IN_SET(?, REPLACE(id_kelas, ' ', '')) 
                  AND FIND_IN_SET(?, REPLACE(id_mapel, ' ', '')) 
                  AND id_tahun_ajaran = ?
            ", [$id_guru, $id_guru, $id_kelas, $id_mapel, $tahun_aktif['id']])->getResultArray();
            
            $jadwal_ids = array_column($jadwal_ids_query, 'id');
            
            $mapel_info = $db->table('tb_mata_pelajaran')->where('id', $id_mapel)->get()->getRowArray();
            $kelas_info = $db->table('tb_kelas')->where('id', $id_kelas)->get()->getRowArray();
            $selectedJadwal = [
                'nama_mapel' => $mapel_info['nama_mapel'] ?? '-',
                'nama_kelas' => $kelas_info['nama_kelas'] ?? '-'
            ];
            
            // Cek apakah ada santri di id_kelas yang dipilih
            $siswa = $db->table('tb_siswa')
                        ->select('tb_siswa.*, k.nama_kelas')
                        ->join('tb_kelas k', 'tb_siswa.id_kelas = k.id', 'left')
                        ->where('tb_siswa.id_kelas', $id_kelas)
                        ->orderBy('tb_siswa.nama', 'ASC')
                        ->get()->getResultArray();

            // Jika di id_kelas tersebut santrinya 0 (misal kelas gabungan jadwal di mana santri terdaftar di kelas pasangannya)
            if (empty($siswa) && !empty($jadwal_ids_query)) {
                $all_kelas_in_jadwal = [];
                foreach ($jadwal_ids_query as $jq) {
                    $arr = array_map('trim', explode(',', $jq['id_kelas']));
                    $all_kelas_in_jadwal = array_merge($all_kelas_in_jadwal, $arr);
                }
                $all_kelas_in_jadwal = array_unique(array_filter($all_kelas_in_jadwal));
                if (!empty($all_kelas_in_jadwal)) {
                    $siswa = $db->table('tb_siswa')
                                ->select('tb_siswa.*, k.nama_kelas')
                                ->join('tb_kelas k', 'tb_siswa.id_kelas = k.id', 'left')
                                ->whereIn('tb_siswa.id_kelas', $all_kelas_in_jadwal)
                                ->orderBy('tb_siswa.nama', 'ASC')
                                ->get()->getResultArray();
                }
            }
            
            if (!empty($jadwal_ids)) {
                $in_ids = implode(',', array_map('intval', $jadwal_ids));
                
                $tp_row = $db->query("
                    SELECT COUNT(DISTINCT tanggal) as total
                    FROM tb_absensi_pelajaran
                    WHERE id_jadwal IN ($in_ids) AND id_tahun_ajaran = ?
                ", [$tahun_aktif['id']])->getRow();
                $total_pertemuan = $tp_row ? (int)$tp_row->total : 0;

                $absensi_counts = $db->query("
                    SELECT id_siswa, status, COUNT(*) as total
                    FROM tb_absensi_pelajaran
                    WHERE id_jadwal IN ($in_ids) AND id_tahun_ajaran = ?
                    GROUP BY id_siswa, status
                ", [$tahun_aktif['id']])->getResultArray();

                $counts_by_siswa = [];
                foreach ($absensi_counts as $ac) {
                    if (!isset($counts_by_siswa[$ac['id_siswa']])) {
                        $counts_by_siswa[$ac['id_siswa']] = [];
                    }
                    $counts_by_siswa[$ac['id_siswa']][$ac['status']] = (int)$ac['total'];
                }

                foreach ($siswa as $s) {
                    $c = $counts_by_siswa[$s['id']] ?? [];
                    $hadir = $c['Hadir'] ?? 0;
                    $izin = $c['Izin'] ?? 0;
                    $sakit = $c['Sakit'] ?? 0;
                    $alpa = $c['Alpa'] ?? 0;
                    $bolos = $c['Bolos'] ?? 0;

                    $persentase = 0;
                    if ($total_pertemuan > 0) {
                        $persentase = round(($hadir / $total_pertemuan) * 100);
                        if ($persentase > 100) $persentase = 100;
                    }

                    $rekap[] = [
                        'id_siswa' => $s['id'],
                        'nis' => $s['nis'],
                        'nama' => $s['nama'],
                        'nama_kelas' => $s['nama_kelas'] ?? '-',
                        'hadir' => $hadir,
                        'izin' => $izin,
                        'sakit' => $sakit,
                        'alpa' => $alpa,
                        'bolos' => $bolos,
                        'persentase' => $persentase
                    ];
                }
            }
        }

        return view('guru/absensi_rekap', [
            'tahun_aktif' => $tahun_aktif,
            'filterKelasMapel' => $jadwal,
            'jadwalSummary' => $jadwal_summary,
            'id_jadwal' => $id_jadwal,
            'id_kelas' => $id_kelas,
            'id_mapel' => $id_mapel,
            'selectedJadwal' => $selectedJadwal,
            'total_pertemuan' => $total_pertemuan,
            'rekap' => $rekap
        ]);
    }
}