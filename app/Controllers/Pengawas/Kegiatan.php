<?php

namespace App\Controllers\Pengawas;

use App\Models\PengawasKegiatanModel;
use App\Models\PengawasPesertaModel;
use App\Models\TahunAjaranModel;

class Kegiatan extends \App\Controllers\Pengawas
{
    public function index()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        
        // Ambil tahun ajaran aktif
        $tahunAktif = $db->table('tb_tahun_ajaran')->where('is_active', 1)->get()->getRowArray();
        if (!$tahunAktif) {
            return redirect()->to(base_url('pengawas/dashboard'))->with('error', 'Belum ada tahun ajaran aktif.');
        }

        $kegiatanModel = new PengawasKegiatanModel();
        $kegiatans = $kegiatanModel->where('id_tahun_ajaran', $tahunAktif['id'])->findAll();

        $data = [
            'kegiatans' => $kegiatans,
            'tahun_aktif' => $tahunAktif,
        ];

        return view('pengawas/kegiatan/index', $data);
    }

    public function save()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $id = $this->request->getPost('id');
        $nama_kegiatan = $this->request->getPost('nama_kegiatan');
        $hari = $this->request->getPost('hari');
        $jam_mulai = $this->request->getPost('jam_mulai');
        $jam_selesai = $this->request->getPost('jam_selesai');
        
        $db = \Config\Database::connect();
        $tahunAktif = $db->table('tb_tahun_ajaran')->where('is_active', 1)->get()->getRowArray();

        $kegiatanModel = new PengawasKegiatanModel();

        $data = [
            'nama_kegiatan' => $nama_kegiatan,
            'hari' => $hari,
            'jam_mulai' => $jam_mulai,
            'jam_selesai' => $jam_selesai,
            'id_tahun_ajaran' => $tahunAktif['id']
        ];

        if ($id) {
            $kegiatanModel->update($id, $data);
            $msg = 'Kegiatan berhasil diupdate.';
        } else {
            $kegiatanModel->insert($data);
            $msg = 'Kegiatan berhasil ditambahkan.';
        }

        return redirect()->to(base_url('pengawas/kegiatan'))->with('success', $msg);
    }

    public function delete()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $id = $this->request->getPost('id');
        $kegiatanModel = new PengawasKegiatanModel();
        
        // Delete related participants and attendance first?
        $db = \Config\Database::connect();
        $db->table('tb_pengawas_peserta')->where('id_kegiatan', $id)->delete();
        $db->table('tb_pengawas_absensi')->where('id_kegiatan', $id)->delete();
        
        $kegiatanModel->delete($id);

        return redirect()->to(base_url('pengawas/kegiatan'))->with('success', 'Kegiatan berhasil dihapus.');
    }

    public function peserta($id_kegiatan)
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        
        $kegiatanModel = new PengawasKegiatanModel();
        $kegiatan = $kegiatanModel->find($id_kegiatan);
        
        if (!$kegiatan) {
            return redirect()->to(base_url('pengawas/kegiatan'))->with('error', 'Kegiatan tidak ditemukan.');
        }

        // Semua guru
        $gurus = $db->table('tb_guru')->get()->getResultArray();
        
        // Guru yang sudah ditugaskan
        $pesertaModel = new PengawasPesertaModel();
        $peserta = $pesertaModel->where('id_kegiatan', $id_kegiatan)->findAll();
        
        $pesertaIds = array_column($peserta, 'id_guru');

        $data = [
            'kegiatan' => $kegiatan,
            'gurus' => $gurus,
            'peserta_ids' => $pesertaIds
        ];

        return view('pengawas/kegiatan/peserta', $data);
    }

    public function savePeserta()
    {
        if ($redirect = $this->requirePengawas()) {
            return $redirect;
        }

        $id_kegiatan = $this->request->getPost('id_kegiatan');
        $gurus = $this->request->getPost('gurus'); // array of guru ids

        if (!$gurus) $gurus = [];

        $db = \Config\Database::connect();
        
        // Hapus peserta lama
        $db->table('tb_pengawas_peserta')->where('id_kegiatan', $id_kegiatan)->delete();

        // Insert baru
        if (count($gurus) > 0) {
            $dataInsert = [];
            foreach ($gurus as $id_guru) {
                $dataInsert[] = [
                    'id_kegiatan' => $id_kegiatan,
                    'id_guru' => $id_guru
                ];
            }
            $db->table('tb_pengawas_peserta')->insertBatch($dataInsert);
        }

        return redirect()->to(base_url('pengawas/kegiatan'))->with('success', 'Peserta kegiatan berhasil diupdate.');
    }
}
