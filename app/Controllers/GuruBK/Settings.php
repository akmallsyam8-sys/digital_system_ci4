<?php

namespace App\Controllers\GuruBK;

use App\Controllers\BaseController;
use App\Models\PengaturanPresensiModel;
use CodeIgniter\HTTP\ResponseInterface;

class Settings extends \App\Controllers\GuruBK
{
    public function index()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $session = session();
        if (!$session->get('login') || $session->get('role') !== 'gurubk') {
            return redirect()->to(base_url('login'));
        }

        $model = new PengaturanPresensiModel();
        $pengaturan = $model->getPengaturan();

        return view('gurubk/settings', [
            'pengaturan' => $pengaturan
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $session = session();
        if (!$session->get('login') || $session->get('role') !== 'gurubk') {
            return $this->response->setJSON(['ok' => false, 'message' => 'Unauthorized']);
        }

        $model = new PengaturanPresensiModel();
        
        $jamMasuk = $this->request->getPost('jam_masuk');
        $jamPulang = $this->request->getPost('jam_pulang');
        $jamReset = $this->request->getPost('jam_reset');

        if (empty($jamMasuk) || empty($jamPulang) || empty($jamReset)) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Semua kolom jam wajib diisi.'
            ]);
        }
        
        $poinTerlambat = (int) $this->request->getPost('poin_terlambat');
        $poinBolos = (int) $this->request->getPost('poin_bolos');
        $poinAlpa = (int) $this->request->getPost('poin_alpa');
        $poinAlpaSholat = (int) $this->request->getPost('poin_alpa_sholat');
        $poinAlpaKegiatan = (int) $this->request->getPost('poin_alpa_kegiatan');
        $poinAlpaPelajaran = (int) $this->request->getPost('poin_alpa_pelajaran');
        
        $isMesinAkademikActive = (int) $this->request->getPost('is_mesin_akademik_active');
        $isMesinSholatActive = (int) $this->request->getPost('is_mesin_sholat_active');
        $isMesinKegiatanActive = (int) $this->request->getPost('is_mesin_kegiatan_active');
        $isMesinPelajaranActive = (int) $this->request->getPost('is_mesin_pelajaran_active');
        
        $defaultAbsensiPelajaran = $this->request->getPost('default_absensi_pelajaran') ?? 'Hadir';

        $pengaturan = $model->first();
        if ($pengaturan) {
            $model->update($pengaturan['id'], [
                'jam_masuk' => $jamMasuk,
                'jam_pulang' => $jamPulang,
                'jam_reset' => $jamReset,
                'poin_terlambat' => $poinTerlambat,
                'poin_bolos' => $poinBolos,
                'poin_alpa' => $poinAlpa,
                'poin_alpa_sholat' => $poinAlpaSholat,
                'poin_alpa_kegiatan' => $poinAlpaKegiatan,
                'poin_alpa_pelajaran' => $poinAlpaPelajaran,
                'is_mesin_akademik_active' => $isMesinAkademikActive,
                'is_mesin_sholat_active' => $isMesinSholatActive,
                'is_mesin_kegiatan_active' => $isMesinKegiatanActive,
                'is_mesin_pelajaran_active' => $isMesinPelajaranActive,
                'default_absensi_pelajaran' => $defaultAbsensiPelajaran
            ]);
        } else {
            $model->insert([
                'jam_masuk' => $jamMasuk,
                'jam_pulang' => $jamPulang,
                'jam_reset' => $jamReset,
                'poin_terlambat' => $poinTerlambat,
                'poin_bolos' => $poinBolos,
                'poin_alpa' => $poinAlpa,
                'poin_alpa_sholat' => $poinAlpaSholat,
                'poin_alpa_kegiatan' => $poinAlpaKegiatan,
                'poin_alpa_pelajaran' => $poinAlpaPelajaran,
                'is_mesin_akademik_active' => $isMesinAkademikActive,
                'is_mesin_sholat_active' => $isMesinSholatActive,
                'is_mesin_kegiatan_active' => $isMesinKegiatanActive,
                'is_mesin_pelajaran_active' => $isMesinPelajaranActive,
                'default_absensi_pelajaran' => $defaultAbsensiPelajaran
            ]);
        }

        return $this->response->setJSON([
            'ok' => true
        ]);
    }
}
