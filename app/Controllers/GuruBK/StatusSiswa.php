<?php

namespace App\Controllers\GuruBK;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class StatusSiswa extends \App\Controllers\GuruBK
{
    public function index()
    {
        if ($redirect = $this->requireGuruOrBK()) { return $redirect; }

        $session = session();
        if (!$session->get('login') || !in_array($session->get('role'), ['gurubk', 'guru'])) {
            return redirect()->to(base_url('login'));
        }

        $db = \Config\Database::connect();
        
        $siswa = $db->query("
            SELECT s.*, k.nama_kelas as kelas 
            FROM tb_siswa s 
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id 
            ORDER BY s.nama ASC
        ")->getResultArray();

        // Ambil daftar kelas unik untuk filter
        $kelasList = $db->query("
            SELECT DISTINCT k.nama_kelas as kelas 
            FROM tb_siswa s 
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id 
            WHERE k.nama_kelas IS NOT NULL
            ORDER BY k.nama_kelas ASC
        ")->getResultArray();

        return view('gurubk/status_siswa', [
            'siswa' => $siswa,
            'kelasList' => array_column($kelasList, 'kelas')
        ]);
    }

    public function update(): ResponseInterface
    {
        if ($redirect = $this->requireGuruOrBK()) { return $redirect; }

        $session = session();
        if (!$session->get('login') || !in_array($session->get('role'), ['gurubk', 'guru'])) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Unauthorized']);
        }

        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        if (!in_array($status, ['aktif', 'sakit', 'izin', 'pulang'])) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Status tidak valid']);
        }

        $db = \Config\Database::connect();
        
        $db->transStart();
        
        $db->table('tb_siswa')->where('id', $id)->update(['status_absen' => $status]);
        
        $today = date('Y-m-d');
        if (in_array($status, ['sakit', 'izin', 'pulang'])) {
            $cek = $db->table('tb_presensi_siswa')
                      ->where('id_siswa', $id)
                      ->where('tanggal', $today)
                      ->get()->getRowArray();
                      
            if ($cek) {
                $db->table('tb_presensi_siswa')
                   ->where('id', $cek['id'])
                   ->update([
                       'jam_masuk' => '00:00:00',
                       'jam_keluar' => '00:00:00',
                       'status' => $status
                   ]);
            } else {
                $db->table('tb_presensi_siswa')->insert([
                    'id_siswa' => $id,
                    'tanggal' => $today,
                    'jam_masuk' => '00:00:00',
                    'jam_keluar' => '00:00:00',
                    'status' => $status
                ]);
            }
        } else {
            // status is 'aktif'
            // If there's a sakit/izin/pulang record for today in tb_presensi_siswa, remove it
            $db->table('tb_presensi_siswa')
               ->where('id_siswa', $id)
               ->where('tanggal', $today)
               ->whereIn('status', ['sakit', 'izin', 'pulang'])
               ->delete();
        }
        
        $db->transComplete();

        return $this->response->setJSON(['ok' => true]);
    }
}
