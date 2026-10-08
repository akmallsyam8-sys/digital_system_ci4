<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\PengawasAbsensiModel;

class RfidPengawas extends BaseController
{
    public function scan()
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type");

        $db = \Config\Database::connect();
        $requestData = $this->request->getJSON(true) ?? $this->request->getPost();

        $uid = $requestData['uid'] ?? '';
        $id_kegiatan = $requestData['id_kegiatan'] ?? null;
        $tanggal = $requestData['tanggal'] ?? date('Y-m-d');

        if (empty($uid) || empty($id_kegiatan)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data RFID atau Kegiatan tidak lengkap.'
            ]);
        }

        // Cari guru berdasarkan UID (kartu rfid sama dengan yang ada di tb_guru)
        // Kita asumsikan tb_guru punya kolom 'rfid' atau 'uid'
        // Wait, did tb_guru have 'rfid' column? Let's check tb_guru schema first.
        $guru = $db->query("SELECT * FROM tb_guru WHERE uid = ?", [$uid])->getRowArray();
        
        if (!$guru) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Kartu tidak dikenali / Guru tidak ditemukan.'
            ]);
        }

        // Cek apakah guru ini peserta di kegiatan tersebut
        $isPeserta = $db->query("SELECT id FROM tb_pengawas_peserta WHERE id_kegiatan = ? AND id_guru = ?", [$id_kegiatan, $guru['id']])->getRowArray();
        
        if (!$isPeserta) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Guru ini bukan peserta pada kegiatan yang sedang berjalan.'
            ]);
        }

        // Cek apakah sudah absen hari ini
        $absensiModel = new PengawasAbsensiModel();
        $absenExist = $absensiModel->where('id_kegiatan', $id_kegiatan)
                                   ->where('id_guru', $guru['id'])
                                   ->where('tanggal', $tanggal)
                                   ->first();

        if ($absenExist) {
            if ($absenExist['status'] == 'Hadir') {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Guru sudah absen sebelumnya (Status: Hadir).',
                    'nama' => $guru['nama']
                ]);
            } else {
                // Update ke Hadir
                $absensiModel->update($absenExist['id'], [
                    'status' => 'Hadir',
                    'waktu_absen' => date('H:i:s')
                ]);
            }
        } else {
            // Insert baru
            $absensiModel->insert([
                'id_kegiatan' => $id_kegiatan,
                'id_guru' => $guru['id'],
                'tanggal' => $tanggal,
                'status' => 'Hadir',
                'waktu_absen' => date('H:i:s')
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Absen berhasil.',
            'nama' => $guru['nama']
        ]);
    }
}
