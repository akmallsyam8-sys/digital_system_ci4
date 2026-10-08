<?php

namespace App\Controllers\GuruBK;

use App\Controllers\BaseController;

class Pelanggaran extends \App\Controllers\GuruBK
{
    public function input()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $db = \Config\Database::connect();
        
        $siswa = $db->table('tb_siswa')
                    ->select('tb_siswa.id, tb_siswa.nis, tb_siswa.nama, tb_kelas.nama_kelas')
                    ->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left')
                    ->orderBy('tb_kelas.nama_kelas', 'ASC')
                    ->orderBy('tb_siswa.nama', 'ASC')
                    ->get()->getResultArray();
                    
        $kategori = $db->table('tb_kategori_pelanggaran')->orderBy('nama_pelanggaran', 'ASC')->get()->getResultArray();
        
        // Guru BK can view ALL violations, not just their own
        $pelanggaranModel = new \App\Models\PelanggaranSiswaModel();
        
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 1;
        
        $data = [
            'siswa' => $siswa,
            'kategori' => $kategori,
            'riwayat' => $pelanggaranModel->getPelanggaranLengkap(null, $id_tahun_ajaran)
        ];
        
        return view('gurubk/pelanggaran/input', $data);
    }
    
    public function save()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $pelanggaranModel = new \App\Models\PelanggaranSiswaModel();
        
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 1;
        
        $data = [
            'id_siswa' => $this->request->getPost('id_siswa'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'id_tahun_ajaran' => $id_tahun_ajaran,
            'pelapor_id' => session()->get('id'),
            'pelapor_role' => 'gurubk',
            'tanggal' => $this->request->getPost('tanggal') ?: date('Y-m-d'),
            'keterangan' => $this->request->getPost('keterangan')
        ];
        
        $pelanggaranModel->insert($data);
        return redirect()->to('/gurubk/pelanggaran/input')->with('success', 'Laporan pelanggaran berhasil disimpan.');
    }
    
    public function deletePelanggaran()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $pelanggaranModel = new \App\Models\PelanggaranSiswaModel();
        $id = $this->request->getPost('id');
        
        if ($id) {
            $pelanggaranModel->delete($id);
            return redirect()->to('/gurubk/pelanggaran/input')->with('success', 'Data pelanggaran berhasil dihapus.');
        }
        
        return redirect()->to('/gurubk/pelanggaran/input');
    }
    
    public function rekap()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $db = \Config\Database::connect();
        
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 0;
        
        $rekapRaw = $db->query("
            SELECT s.id, s.nis, s.nama, k.nama_kelas, 
                   (SELECT COUNT(*) FROM tb_pelanggaran_siswa p WHERE p.id_siswa = s.id AND p.id_tahun_ajaran = ?) as total_kasus,
                   (SELECT COALESCE(SUM(kat.poin), 0) FROM tb_pelanggaran_siswa p JOIN tb_kategori_pelanggaran kat ON p.id_kategori = kat.id WHERE p.id_siswa = s.id AND p.id_tahun_ajaran = ?) as total_pelanggaran,
                   (SELECT COALESCE(SUM(katp.poin), 0) FROM tb_penghargaan_siswa ph JOIN tb_kategori_penghargaan katp ON ph.id_kategori_penghargaan = katp.id WHERE ph.id_siswa = s.id AND ph.id_tahun_ajaran = ?) as total_penghargaan
            FROM tb_siswa s
            LEFT JOIN tb_kelas k ON s.id_kelas = k.id
            ORDER BY s.nama ASC
        ", [$id_tahun_ajaran, $id_tahun_ajaran, $id_tahun_ajaran])->getResultArray();
        
        helper('poin');
        
        $rekap = [];
        foreach ($rekapRaw as $r) {
            $poin_data = hitung_poin_santri($r['id'], $id_tahun_ajaran);
            
            $r['total_pelanggaran_manual'] = $poin_data['total_pelanggaran_manual'];
            $r['total_pelanggaran_presensi'] = $poin_data['total_pelanggaran_presensi'];
            $r['total_pelanggaran_agenda'] = $poin_data['total_pelanggaran_agenda'];
            $r['total_pelanggaran'] = $poin_data['total_pelanggaran'];
            
            $rekap[] = $r;
        }
        
        $data = [
            'rekap' => $rekap
        ];
        
        return view('gurubk/pelanggaran/rekap', $data);
    }
    public function index()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $pelanggaranModel = new \App\Models\PelanggaranSiswaModel();
        
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 1;
        $data = [
            'pelanggaran' => $pelanggaranModel->getPelanggaranLengkap(null, $id_tahun_ajaran)
        ];
        
        return view('gurubk/pelanggaran/index', $data);
    }
    
    public function kategori()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $kategoriModel = new \App\Models\KategoriPelanggaranModel();
        
        $data = [
            'kategori' => $kategoriModel->findAll()
        ];
        
        return view('gurubk/pelanggaran/kategori', $data);
    }
    
    public function kategoriSave()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $kategoriModel = new \App\Models\KategoriPelanggaranModel();
        $id = $this->request->getPost('id');
        
        $data = [
            'nama_pelanggaran' => $this->request->getPost('nama_pelanggaran'),
            'poin'             => $this->request->getPost('poin')
        ];
        
        if ($id) {
            $kategoriModel->update($id, $data);
            $msg = 'Kategori berhasil diperbarui.';
        } else {
            $kategoriModel->insert($data);
            $msg = 'Kategori berhasil ditambahkan.';
        }
        
        return redirect()->to('/gurubk/pelanggaran/kategori')->with('success', $msg);
    }
    
    public function kategoriDelete()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $kategoriModel = new \App\Models\KategoriPelanggaranModel();
        $id = $this->request->getPost('id');
        
        if ($id) {
            $kategoriModel->delete($id);
            return redirect()->to('/gurubk/pelanggaran/kategori')->with('success', 'Kategori berhasil dihapus.');
        }
        
        return redirect()->to('/gurubk/pelanggaran/kategori');
    }
}
