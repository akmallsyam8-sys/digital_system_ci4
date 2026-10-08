<?php

namespace App\Controllers\Pengawas;

use App\Models\PengawasKegiatanModel;
use App\Models\PengawasPesertaModel;
use App\Models\PengawasAbsensiModel;

class Absensi extends \App\Controllers\Pengawas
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
        // Hari ini
        $hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $hariIni = $hariList[date('w')];
        
        // Ambil kegiatan yang harinya cocok dengan hari ini di tahun ajaran aktif
        $kegiatans = $kegiatanModel->where('id_tahun_ajaran', $tahunAktif['id'])
                                   ->where('hari', $hariIni)
                                   ->findAll();

        $data = [
            'kegiatans' => $kegiatans,
            'hariIni' => $hariIni,
            'tanggal' => date('Y-m-d')
        ];

        return view('pengawas/absensi/index', $data);
    }

    public function input($id_kegiatan)
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $tanggal = $this->request->getGet('tanggal') ?: date('Y-m-d');

        $kegiatanModel = new PengawasKegiatanModel();
        $kegiatan = $kegiatanModel->find($id_kegiatan);
        if (!$kegiatan) {
            return redirect()->to(base_url('pengawas/absensi'))->with('error', 'Kegiatan tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        
        // Ambil guru peserta
        $peserta = $db->query("
            SELECT g.* 
            FROM tb_pengawas_peserta p 
            JOIN tb_guru g ON p.id_guru = g.id 
            WHERE p.id_kegiatan = ?
        ", [$id_kegiatan])->getResultArray();

        // Ambil absensi existing
        $absensiModel = new PengawasAbsensiModel();
        $absensi = $absensiModel->where('id_kegiatan', $id_kegiatan)
                                ->where('tanggal', $tanggal)
                                ->findAll();
        
        $absensiMap = [];
        foreach ($absensi as $ab) {
            $absensiMap[$ab['id_guru']] = $ab;
        }

        $data = [
            'kegiatan' => $kegiatan,
            'tanggal' => $tanggal,
            'peserta' => $peserta,
            'absensiMap' => $absensiMap
        ];

        return view('pengawas/absensi/input', $data);
    }

    public function save()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $id_kegiatan = $this->request->getPost('id_kegiatan');
        $tanggal = $this->request->getPost('tanggal');
        $kehadiran = $this->request->getPost('kehadiran'); // array[id_guru] => status
        
        if (!$kehadiran) $kehadiran = [];

        $absensiModel = new PengawasAbsensiModel();

        foreach ($kehadiran as $id_guru => $status) {
            // Cek exist
            $exist = $absensiModel->where('id_kegiatan', $id_kegiatan)
                                  ->where('tanggal', $tanggal)
                                  ->where('id_guru', $id_guru)
                                  ->first();

            $waktu = ($status == 'Hadir') ? date('H:i:s') : null;

            if ($exist) {
                if ($status == 'Kosong') {
                    $absensiModel->delete($exist['id']);
                } else {
                    $absensiModel->update($exist['id'], [
                        'status' => $status,
                        'waktu_absen' => ($exist['status'] == 'Hadir' && $status == 'Hadir') ? $exist['waktu_absen'] : $waktu
                    ]);
                }
            } else {
                if ($status != 'Kosong') {
                    $absensiModel->insert([
                        'id_kegiatan' => $id_kegiatan,
                        'id_guru' => $id_guru,
                        'tanggal' => $tanggal,
                        'status' => $status,
                        'waktu_absen' => $waktu
                    ]);
                }
            }
        }

        return redirect()->to(base_url("pengawas/absensi/input/$id_kegiatan?tanggal=$tanggal"))
                         ->with('success', 'Absensi berhasil disimpan.');
    }
}
