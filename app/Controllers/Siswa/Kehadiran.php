<?php
namespace App\Controllers\Siswa;
use App\Controllers\BaseController;

class Kehadiran extends \App\Controllers\Siswa {
    public function index() {
        if ($redirect = $this->requireSiswa()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_siswa = session()->get('id');
        
        $tahun_aktif = get_tahun_aktif();
        
        $rekap = [];
        if ($tahun_aktif) {
            // Ambil semua mapel yang ada di jadwal kelas siswa ini
            $siswa = $db->table('tb_siswa')->where('id', $id_siswa)->get()->getRowArray();
            $id_kelas = $siswa['id_kelas'] ?? 0;
            
            $jadwal = $db->query("
                SELECT j.id as id_jadwal, m.nama_mapel, g.nama as nama_guru
                FROM tb_jadwal_mengajar j
                JOIN tb_mata_pelajaran m ON j.id_mapel = m.id
                JOIN tb_guru g ON j.id_guru = g.id
                WHERE FIND_IN_SET(?, j.id_kelas) AND j.id_tahun_ajaran = ?
            ", [$id_kelas, $tahun_aktif['id']])->getResultArray();
            
            foreach ($jadwal as $j) {
                // Hitung Hadir, Izin, Sakit, Alpa, Bolos
                $absen = $db->query("
                    SELECT status, COUNT(id) as total
                    FROM tb_absensi_pelajaran
                    WHERE id_siswa = ? AND id_jadwal = ? AND id_tahun_ajaran = ?
                    GROUP BY status
                ", [$id_siswa, $j['id_jadwal'], $tahun_aktif['id']])->getResultArray();
                
                $stat = ['Hadir'=>0, 'Izin'=>0, 'Sakit'=>0, 'Pulang'=>0, 'Alpa'=>0, 'Bolos'=>0, 'TotalPertemuan'=>0];
                foreach ($absen as $a) {
                    if (isset($stat[$a['status']])) {
                        $stat[$a['status']] = $a['total'];
                    }
                    $stat['TotalPertemuan'] += $a['total'];
                }
                
                $stat['Persentase'] = ($stat['TotalPertemuan'] > 0) ? round(($stat['Hadir'] / $stat['TotalPertemuan']) * 100) : 0;
                
                $rekap[] = [
                    'nama_mapel' => $j['nama_mapel'],
                    'nama_guru' => $j['nama_guru'],
                    'statistik' => $stat
                ];
            }
        }
        
        return view('siswa/kehadiran', ['rekap' => $rekap, 'tahun_aktif' => $tahun_aktif]);
    }
}