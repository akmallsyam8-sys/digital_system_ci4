<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PengaturanPresensiModel;
use App\Models\PresensiSiswaModel;

class AutoResetPresensiFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Only run check on GET requests to avoid slowing down form submissions (POST)
        if ($request->getMethod() !== 'GET') {
            return;
        }

        $pengaturanModel = new PengaturanPresensiModel();
        $pengaturan = $pengaturanModel->first();
        
        if (!$pengaturan || empty($pengaturan['jam_reset'])) {
            return;
        }

        $today = date('Y-m-d');

        // Cek apakah mesin akademik sedang dimatikan (OFF/Libur)
        if ($pengaturan['is_mesin_akademik_active'] == 0) {
            return; // Berhenti total, jangan jalankan auto-bolos/reset jika sedang libur
        }

        $lastReset = $pengaturan['last_reset_date'];
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        // CATCH UP: Jika reset hari kemarin (atau sebelumnya) belum dilakukan
        if (empty($lastReset) || $lastReset < $yesterday) {
            $db = \Config\Database::connect();
            $db->table('tb_presensi_siswa')
               ->where('tanggal <', $today)
               ->whereNotIn('status', ['sakit', 'izin'])
               ->groupStart()
                   ->where('jam_keluar IS NULL', null, false)
                   ->orWhere('jam_keluar', '00:00:00')
               ->groupEnd()
               ->update(['status' => 'bolos']);
               
            $pengaturanModel->update($pengaturan['id'], [
                'last_reset_date' => $yesterday
            ]);
            $lastReset = $yesterday;
        }

        // Jika belum pernah direset HARI INI
        if ($lastReset < $today) {
            $currentTime = date('H:i:s');
            $jamReset = $pengaturan['jam_reset'];

            // Jika waktu sekarang sudah melewati batas jam_reset
            if ($currentTime >= $jamReset) {
                
                $db = \Config\Database::connect();

                // 1. OTOMATISASI IZIN / SAKIT / PULANG (Smart Toggle)
                $siswaIzinSakit = $db->table('tb_siswa')->whereIn('status_absen', ['sakit', 'izin', 'pulang'])->get()->getResultArray();
                foreach($siswaIzinSakit as $s) {
                    $cek = $db->table('tb_presensi_siswa')->where('id_siswa', $s['id'])->where('tanggal', $today)->get()->getRowArray();
                    if (!$cek) {
                        $db->table('tb_presensi_siswa')->insert([
                            'id_siswa' => $s['id'],
                            'tanggal' => $today,
                            'jam_masuk' => '00:00:00',
                            'jam_keluar' => '00:00:00',
                            'status' => $s['status_absen']
                        ]);
                    }
                }

                // 2. Update status presensi hari ini yang belum tap keluar menjadi Bolos
                $db->table('tb_presensi_siswa')
                   ->where('tanggal', $today)
                   ->whereNotIn('status', ['sakit', 'izin', 'pulang'])
                   ->groupStart()
                       ->where('jam_keluar IS NULL', null, false)
                       ->orWhere('jam_keluar', '00:00:00')
                   ->groupEnd()
                   ->update(['status' => 'bolos']);

                // Tandai bahwa hari ini sudah direset
                $pengaturanModel->update($pengaturan['id'], [
                    'last_reset_date' => $today
                ]);
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
