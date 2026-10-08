<?php
namespace App\Controllers\Siswa;

use App\Controllers\BaseController;

class Kedisiplinan extends \App\Controllers\Siswa
{
    public function index()
    {
        if ($redirect = $this->requireSiswa()) { return $redirect; }
        
        $db = \Config\Database::connect();
        $id = session()->get('id'); // Get current student's ID
        
        // Data Diri Siswa
        $siswa = $db->table('tb_siswa')
                    ->select('tb_siswa.*, tb_kelas.nama_kelas')
                    ->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left')
                    ->where('tb_siswa.id', $id)
                    ->get()->getRowArray();
                    
        if (!$siswa) {
            return redirect()->to('/siswa/dashboard')->with('error', 'Siswa tidak ditemukan.');
        }
        
        // Cek Tahun Ajaran Aktif
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 0;
        
        // Poin Santri
        helper('poin');
        $poin_data = hitung_poin_santri($id, $id_tahun_ajaran);
        
        // Riwayat Pelanggaran
        $pelanggaran = $db->table('tb_pelanggaran_siswa')
                          ->select('tb_pelanggaran_siswa.*, tb_kategori_pelanggaran.nama_pelanggaran, tb_kategori_pelanggaran.poin')
                          ->join('tb_kategori_pelanggaran', 'tb_kategori_pelanggaran.id = tb_pelanggaran_siswa.id_kategori')
                          ->where('tb_pelanggaran_siswa.id_siswa', $id)
                          ->where('tb_pelanggaran_siswa.id_tahun_ajaran', $id_tahun_ajaran)
                          ->orderBy('tb_pelanggaran_siswa.tanggal', 'DESC')
                          ->get()->getResultArray();

        $pengaturan = $db->table('tb_pengaturan_presensi')->get()->getRowArray();
        
        // Riwayat Penghargaan
        $penghargaan = $db->table('tb_penghargaan_siswa')
                          ->select('tb_penghargaan_siswa.*, tb_kategori_penghargaan.nama_penghargaan, tb_kategori_penghargaan.poin')
                          ->join('tb_kategori_penghargaan', 'tb_kategori_penghargaan.id = tb_penghargaan_siswa.id_kategori_penghargaan')
                          ->where('tb_penghargaan_siswa.id_siswa', $id)
                          ->where('tb_penghargaan_siswa.id_tahun_ajaran', $id_tahun_ajaran)
                          ->orderBy('tb_penghargaan_siswa.tanggal', 'DESC')
                          ->get()->getResultArray();
                          
        // Riwayat Kehadiran Akademik
        $absensi_akademik = $db->table('tb_presensi_siswa')
                               ->select('*')
                               ->where('id_siswa', $id)
                               ->where('id_tahun_ajaran', $id_tahun_ajaran)
                               ->orderBy('tanggal', 'DESC')
                               ->get()->getResultArray();
                               
        $taMulai = isset($tahun_ajaran['tanggal_mulai']) ? $tahun_ajaran['tanggal_mulai'] : '2000-01-01';
        $endDateStr = date('Y-m-d');
        if (($pengaturan['is_mesin_akademik_active'] ?? 1) == 1) {
            $currentTimeStr = date('H:i:s');
            $jamPulang = $pengaturan['jam_pulang'] ?? '15:00:00';
            $qHariAktif = $db->query("
                SELECT DISTINCT tanggal 
                FROM tb_presensi_siswa 
                WHERE id_tahun_ajaran = ? 
                  AND tanggal >= ? 
                  AND status NOT IN ('sakit', 'izin')
                  AND (tanggal < ? OR (tanggal = ? AND ? >= ?))
            ", [$id_tahun_ajaran, $taMulai, $endDateStr, $endDateStr, $currentTimeStr, $jamPulang])->getResultArray();
            $akademik_dates = array_column($absensi_akademik, 'tanggal');
            foreach ($qHariAktif as $ha) {
                if (!in_array($ha['tanggal'], $akademik_dates)) {
                    $absensi_akademik[] = [
                        'id' => '',
                        'id_siswa' => $id,
                        'tanggal' => $ha['tanggal'],
                        'jam_masuk' => '-',
                        'jam_keluar' => '-',
                        'status' => 'alpa'
                    ];
                }
            }
            usort($absensi_akademik, function($a, $b) {
                return strtotime($b['tanggal']) - strtotime($a['tanggal']);
            });
        }
                               
        // Riwayat Kehadiran Ibadah & Kegiatan
        $absensi_agenda = $db->table('tb_absensi_agenda')
                             ->select('tb_absensi_agenda.*, tb_agenda_ibadah.nama_agenda, tb_agenda_ibadah.kategori')
                             ->join('tb_agenda_ibadah', 'tb_agenda_ibadah.id = tb_absensi_agenda.id_agenda')
                             ->where('tb_absensi_agenda.id_siswa', $id)
                             ->where('tb_absensi_agenda.id_tahun_ajaran', $id_tahun_ajaran)
                             ->orderBy('tb_absensi_agenda.tanggal', 'DESC')
                             ->get()->getResultArray();
                             
        $agenda_aktif = $db->query("
            SELECT a.tanggal, i.id as id_agenda, i.nama_agenda, i.kategori 
            FROM tb_absensi_agenda a
            JOIN tb_agenda_ibadah i ON i.id = a.id_agenda
            WHERE a.id_tahun_ajaran = ? AND a.tanggal >= ? AND a.tanggal <= ?
            AND (a.tanggal < CURDATE() OR (a.tanggal = CURDATE() AND i.jam_selesai <= CURTIME()))
            GROUP BY a.tanggal, i.id
        ", [$id_tahun_ajaran, $taMulai, $endDateStr])->getResultArray();
        
        $agenda_keys = [];
        foreach ($absensi_agenda as $aa) {
            $agenda_keys[] = $aa['tanggal'] . '_' . $aa['id_agenda'];
        }
        
        foreach ($agenda_aktif as $aa) {
            $key = $aa['tanggal'] . '_' . $aa['id_agenda'];
            if (!in_array($key, $agenda_keys)) {
                $isActive = false;
                if ($aa['kategori'] == 'sholat' && ($pengaturan['is_mesin_sholat_active'] ?? 1) == 1) $isActive = true;
                if ($aa['kategori'] == 'kegiatan' && ($pengaturan['is_mesin_kegiatan_active'] ?? 1) == 1) $isActive = true;
                
                if ($isActive) {
                    $absensi_agenda[] = [
                        'id' => '',
                        'id_siswa' => $id,
                        'id_agenda' => $aa['id_agenda'],
                        'tanggal' => $aa['tanggal'],
                        'kategori' => $aa['kategori'],
                        'nama_agenda' => $aa['nama_agenda'],
                        'status' => 'alpa'
                    ];
                }
            }
        }
        
        usort($absensi_agenda, function($a, $b) {
            return strtotime($b['tanggal']) - strtotime($a['tanggal']);
        });
                             
        // Riwayat Kehadiran Pelajaran
        $absensi_pelajaran = $db->table('tb_absensi_pelajaran')
                                ->select('tb_absensi_pelajaran.*, tb_mata_pelajaran.nama_mapel, tb_guru.nama as nama_guru')
                                ->join('tb_jadwal_mengajar', 'tb_jadwal_mengajar.id = tb_absensi_pelajaran.id_jadwal')
                                ->join('tb_mata_pelajaran', 'tb_mata_pelajaran.id = tb_jadwal_mengajar.id_mapel')
                                ->join('tb_guru', 'tb_guru.id = tb_jadwal_mengajar.id_guru')
                                ->where('tb_absensi_pelajaran.id_siswa', $id)
                                ->where('tb_absensi_pelajaran.id_tahun_ajaran', $id_tahun_ajaran)
                                ->orderBy('tb_absensi_pelajaran.tanggal', 'DESC')
                                ->get()->getResultArray();
                                
        // Riwayat Poin Per Tahun Ajaran
        $riwayat_poin = [];
        $semua_tahun = $db->table('tb_tahun_ajaran')->orderBy('id', 'ASC')->get()->getResultArray();
        foreach ($semua_tahun as $ta) {
            $has_pelanggaran = $db->table('tb_pelanggaran_siswa')->where('id_siswa', $id)->where('id_tahun_ajaran', $ta['id'])->countAllResults() > 0;
            $has_penghargaan = $db->table('tb_penghargaan_siswa')->where('id_siswa', $id)->where('id_tahun_ajaran', $ta['id'])->countAllResults() > 0;
            
            $taMulai = isset($ta['tanggal_mulai']) ? $ta['tanggal_mulai'] : '2000-01-01';
            $taSelesai = isset($ta['tanggal_selesai']) ? $ta['tanggal_selesai'] : date('Y-12-31');
            $has_presensi = $db->table('tb_presensi_siswa')
                               ->where('id_siswa', $id)
                               ->where('tanggal >=', $taMulai)
                               ->where('tanggal <=', $taSelesai)
                               ->countAllResults() > 0;
            
            if ($has_pelanggaran || $has_penghargaan || $has_presensi || $ta['is_active'] == 1) {
                $poin_ta = hitung_poin_santri($id, $ta['id']);
                
                $net_point = $poin_ta['poin_akhir'];
                $status_karakter = '🌟 Sangat Baik';
                $status_color = 'success';
                
                if ($net_point < 60) {
                    $status_karakter = '❌ Bermasalah';
                    $status_color = 'danger';
                } elseif ($net_point < 85) {
                    $status_karakter = '⚠️ Perlu Perhatian';
                    $status_color = 'warning';
                }
                
                $poin_ta['tahun_ajaran'] = $ta['nama_tahun'] . ' - ' . ucfirst($ta['semester']);
                $poin_ta['status_karakter'] = $status_karakter;
                $poin_ta['status_color'] = $status_color;
                $poin_ta['is_active'] = $ta['is_active'];
                $riwayat_poin[] = $poin_ta;
            }
        }

        $kategori_pelanggaran = $db->table('tb_kategori_pelanggaran')->get()->getResultArray();
        $kategori_penghargaan = $db->table('tb_kategori_penghargaan')->get()->getResultArray();

        $data = [
            'title' => 'Detail Kedisiplinan & Presensi',
            'siswa' => $siswa,
            'poin' => $poin_data,
            'pelanggaran' => $pelanggaran,
            'penghargaan' => $penghargaan,
            'absensi_akademik' => $absensi_akademik,
            'absensi_agenda' => $absensi_agenda,
            'absensi_pelajaran' => $absensi_pelajaran,
            'riwayat_poin' => $riwayat_poin,
            'pengaturan' => $pengaturan,
            'kategori_pelanggaran' => $kategori_pelanggaran,
            'kategori_penghargaan' => $kategori_penghargaan,
            'is_siswa_panel' => true
        ];
        
        return view('gurubk/siswa/detail', $data);
    }
}
