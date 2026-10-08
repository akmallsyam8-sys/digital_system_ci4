<?php

namespace App\Controllers\GuruBK;

use App\Controllers\BaseController;

class Siswa extends \App\Controllers\GuruBK
{
    public function index()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $db = \Config\Database::connect();
        
        $siswa = $db->table('tb_siswa')
                    ->select('tb_siswa.id, tb_siswa.nis, tb_siswa.nama, tb_siswa.jenis_kelamin, tb_kelas.nama_kelas')
                    ->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left')
                    ->orderBy('tb_kelas.nama_kelas', 'ASC')
                    ->orderBy('tb_siswa.nama', 'ASC')
                    ->get()->getResultArray();
        $kelas = $db->table('tb_kelas')->orderBy('tingkat', 'ASC')->orderBy('nama_kelas', 'ASC')->get()->getResultArray();
                    
        $data = [
            'title' => 'Daftar Siswa',
            'siswa' => $siswa,
            'kelas' => $kelas
        ];
        
        return view('gurubk/siswa/index', $data);
    }
    
    public function detail($id = null)
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        if (!$id) {
            return redirect()->to('/gurubk/siswa')->with('error', 'Siswa tidak ditemukan.');
        }
        
        $db = \Config\Database::connect();
        
        // Data Diri Siswa
        $siswa = $db->table('tb_siswa')
                    ->select('tb_siswa.*, tb_kelas.nama_kelas')
                    ->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left')
                    ->where('tb_siswa.id', $id)
                    ->get()->getRowArray();
                    
        if (!$siswa) {
            return redirect()->to('/gurubk/siswa')->with('error', 'Siswa tidak ditemukan.');
        }
        
        // Cek Tahun Ajaran Aktif
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 0;
        
        // Poin Santri
        helper('poin');
        $poin_data = hitung_poin_santri($id, $id_tahun_ajaran);
        
        // Riwayat Pelanggaran (Manual dari DB)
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
                               
        // --- INJECT MISSING AKADEMIK (ALPA) ---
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
                        'id' => '', // kosong menandakan belum ada di DB
                        'id_siswa' => $id,
                        'tanggal' => $ha['tanggal'],
                        'jam_masuk' => '-',
                        'jam_keluar' => '-',
                        'status' => 'alpa'
                    ];
                }
            }
            // Sort ulang berdasarkan tanggal DESC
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
                             
        // --- INJECT MISSING AGENDA (ALPA) ---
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
                // Cek status mesin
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
                             
        // Tren Kedisiplinan Lintas Tahun
        $semua_tahun = $db->table('tb_tahun_ajaran')->orderBy('id', 'ASC')->get()->getResultArray();
        $riwayat_poin = [];
        foreach ($semua_tahun as $ta) {
            // Periksa apakah ada aktivitas di tahun ini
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
        
        // Riwayat Kehadiran Pelajaran
        $absensi_pelajaran = $db->table('tb_absensi_pelajaran')
                                ->select('tb_absensi_pelajaran.*, tb_jadwal_mengajar.id_mapel, tb_mata_pelajaran.nama_mapel as nama_mata_pelajaran')
                                ->join('tb_jadwal_mengajar', 'tb_jadwal_mengajar.id = tb_absensi_pelajaran.id_jadwal')
                                ->join('tb_mata_pelajaran', 'tb_mata_pelajaran.id = tb_jadwal_mengajar.id_mapel')
                                ->where('tb_absensi_pelajaran.id_siswa', $id)
                                ->where('tb_absensi_pelajaran.id_tahun_ajaran', $id_tahun_ajaran)
                                ->orderBy('tb_absensi_pelajaran.tanggal', 'DESC')
                                ->get()->getResultArray();

        $data = [
            'title' => 'Detail Profil Siswa',
            'siswa' => $siswa,
            'poin' => $poin_data,
            'riwayat_poin' => $riwayat_poin,
            'pelanggaran' => $pelanggaran,
            'penghargaan' => $penghargaan,
            'absensi_akademik' => $absensi_akademik,
            'absensi_agenda' => $absensi_agenda,
            'absensi_pelajaran' => $absensi_pelajaran,
            'kategori_pelanggaran' => $kategori_pelanggaran,
            'kategori_penghargaan' => $kategori_penghargaan
        ];
        
        return view('gurubk/siswa/detail', $data);
    }

    public function updatePresensi()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $id = $this->request->getPost('id_presensi');
        $id_siswa = $this->request->getPost('id_siswa');
        
        $db = \Config\Database::connect();
        
        if (!$id_siswa) {
            return redirect()->back()->with('error', 'Data tidak valid.');
        }

        $data = [
            'status' => $this->request->getPost('status'),
            'jam_masuk' => $this->request->getPost('jam_masuk') ?: null,
            'jam_keluar' => $this->request->getPost('jam_keluar') ?: null,
        ];

        if (empty($id)) {
            // Jika ID kosong, berarti record aslinya belum ada di DB (dijenerate alpa otomatis)
            $data['id_siswa'] = $id_siswa;
            $data['id_tahun_ajaran'] = get_tahun_aktif()['id'] ?? 1;
            $data['tanggal'] = $this->request->getPost('tanggal');
            if (empty($data['tanggal'])) {
                return redirect()->back()->with('error', 'Tanggal tidak valid.');
            }
            $db->table('tb_presensi_siswa')->insert($data);
        } else {
            $db->table('tb_presensi_siswa')->where('id', $id)->update($data);
        }

        return redirect()->to('/gurubk/siswa/detail/' . $id_siswa . '#absen')->with('success', 'Data presensi berhasil diperbarui.');
    }

    public function updateAbsensiPelajaran()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $id = $this->request->getPost('id_absensi');
        $id_siswa = $this->request->getPost('id_siswa');
        
        $db = \Config\Database::connect();
        
        if (!$id) {
            return redirect()->back()->with('error', 'Data tidak valid.');
        }

        $data = [
            'status' => $this->request->getPost('status'),
            'catatan' => $this->request->getPost('catatan') ?: null,
        ];

        $db->table('tb_absensi_pelajaran')->where('id', $id)->update($data);

        return redirect()->to('/gurubk/siswa/detail/' . $id_siswa . '#pelajaran')->with('success', 'Status absensi pelajaran berhasil diperbarui.');
    }

    public function updatePelanggaran()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $id = $this->request->getPost('id_pelanggaran');
        $id_siswa = $this->request->getPost('id_siswa');
        
        $db = \Config\Database::connect();
        
        if (!$id || !$id_siswa) {
            return redirect()->back()->with('error', 'Data tidak valid.');
        }

        $data = [
            'id_kategori' => $this->request->getPost('id_kategori'),
            'keterangan' => $this->request->getPost('keterangan'),
            'tanggal' => $this->request->getPost('tanggal'),
        ];

        $db->table('tb_pelanggaran_siswa')->where('id', $id)->update($data);

        return redirect()->to('/gurubk/siswa/detail/' . $id_siswa . '#pelanggaran')->with('success', 'Data pelanggaran berhasil diperbarui.');
    }

    public function updatePenghargaan()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $id = $this->request->getPost('id_penghargaan');
        $id_siswa = $this->request->getPost('id_siswa');
        
        $db = \Config\Database::connect();
        
        if (!$id || !$id_siswa) {
            return redirect()->back()->with('error', 'Data tidak valid.');
        }

        $data = [
            'id_kategori_penghargaan' => $this->request->getPost('id_kategori_penghargaan'),
            'keterangan' => $this->request->getPost('keterangan'),
            'tanggal' => $this->request->getPost('tanggal'),
        ];

        $db->table('tb_penghargaan_siswa')->where('id', $id)->update($data);

        return redirect()->to('/gurubk/siswa/detail/' . $id_siswa . '#penghargaan')->with('success', 'Data penghargaan berhasil diperbarui.');
    }

    public function deletePelanggaran($id, $id_siswa)
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $db = \Config\Database::connect();
        $db->table('tb_pelanggaran_siswa')->where('id', $id)->delete();
        return redirect()->to('/gurubk/siswa/detail/' . $id_siswa . '#pelanggaran')->with('success', 'Data pelanggaran berhasil dihapus.');
    }

    public function deletePenghargaan($id, $id_siswa)
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $db = \Config\Database::connect();
        $db->table('tb_penghargaan_siswa')->where('id', $id)->delete();
        return redirect()->to('/gurubk/siswa/detail/' . $id_siswa . '#penghargaan')->with('success', 'Data penghargaan berhasil dihapus.');
    }

    public function updateAbsensiAgenda()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $id = $this->request->getPost('id_absensi');
        $id_siswa = $this->request->getPost('id_siswa');
        
        $db = \Config\Database::connect();
        
        if (!$id_siswa) {
            return redirect()->back()->with('error', 'Data tidak valid.');
        }

        $data = [
            'status' => $this->request->getPost('status')
        ];

        if (empty($id)) {
            // Insert data baru jika aslinya alpa otomatis
            $data['id_siswa'] = $id_siswa;
            $data['id_tahun_ajaran'] = get_tahun_aktif()['id'] ?? 1;
            $data['id_agenda'] = $this->request->getPost('id_agenda');
            $data['tanggal'] = $this->request->getPost('tanggal');
            $db->table('tb_absensi_agenda')->insert($data);
        } else {
            $db->table('tb_absensi_agenda')->where('id', $id)->update($data);
        }

        return redirect()->to('/gurubk/siswa/detail/' . $id_siswa)->with('success', 'Data absensi agenda/ibadah berhasil diperbarui.');
    }
}
