<?php

namespace App\Controllers\Pengawas;

use App\Models\PengawasKegiatanModel;
use App\Models\PengawasAbsensiModel;

class Rekap extends \App\Controllers\Pengawas
{
    public function index()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        
        $tahunAktif = $db->table('tb_tahun_ajaran')->where('is_active', 1)->get()->getRowArray();
        if (!$tahunAktif) {
            return redirect()->to(base_url('pengawas/dashboard'))->with('error', 'Belum ada tahun ajaran aktif.');
        }

        $kegiatanModel = new PengawasKegiatanModel();
        $kegiatans = $kegiatanModel->where('id_tahun_ajaran', $tahunAktif['id'])->findAll();

        $id_kegiatan = $this->request->getGet('id_kegiatan');
        $bulan = $this->request->getGet('bulan') ?: date('Y-m');

        $rekapData = [];
        $kegiatanTerpilih = null;

        if ($id_kegiatan) {
            $kegiatanTerpilih = $kegiatanModel->find($id_kegiatan);
            
            // Ambil peserta
            $peserta = $db->query("
                SELECT g.id, g.nama, g.nip 
                FROM tb_pengawas_peserta p 
                JOIN tb_guru g ON p.id_guru = g.id 
                WHERE p.id_kegiatan = ?
            ", [$id_kegiatan])->getResultArray();

            // Ambil absensi bulan tersebut
            $absensi = $db->query("
                SELECT id_guru, status, COUNT(id) as total 
                FROM tb_pengawas_absensi 
                WHERE id_kegiatan = ? AND DATE_FORMAT(tanggal, '%Y-%m') = ?
                GROUP BY id_guru, status
            ", [$id_kegiatan, $bulan])->getResultArray();

            $absMap = [];
            foreach ($absensi as $ab) {
                $absMap[$ab['id_guru']][$ab['status']] = $ab['total'];
            }

            foreach ($peserta as $p) {
                $rekapData[] = [
                    'nama' => $p['nama'],
                    'nip' => $p['nip'],
                    'hadir' => $absMap[$p['id']]['Hadir'] ?? 0,
                    'sakit' => $absMap[$p['id']]['Sakit'] ?? 0,
                    'izin' => $absMap[$p['id']]['Izin'] ?? 0,
                    'alpa' => $absMap[$p['id']]['Alpa'] ?? 0,
                ];
            }
        }

        $data = [
            'kegiatans' => $kegiatans,
            'id_kegiatan' => $id_kegiatan,
            'kegiatanTerpilih' => $kegiatanTerpilih,
            'bulan' => $bulan,
            'rekapData' => $rekapData
        ];

        return view('pengawas/rekap/index', $data);
    }
}
