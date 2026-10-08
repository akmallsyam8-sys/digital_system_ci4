<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;

class Pelanggaran extends \App\Controllers\Guru
{
    public function index()
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_guru = session()->get('id');
        
        // Guru bisa melihat semua siswa
        $siswa = $db->table('tb_siswa')
                    ->select('tb_siswa.id, tb_siswa.nis, tb_siswa.nama, tb_kelas.nama_kelas')
                    ->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left')
                    ->orderBy('tb_kelas.nama_kelas', 'ASC')
                    ->orderBy('tb_siswa.nama', 'ASC')
                    ->get()->getResultArray();
                    
        $kategori = $db->table('tb_kategori_pelanggaran')->orderBy('nama_pelanggaran', 'ASC')->get()->getResultArray();
        
        $tahun_aktif = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_aktif ? $tahun_aktif['id'] : 1;
        
        // Get history reported by this specific Guru only (or all if we want to mimic BK, but usually Guru only sees their own reports)
        // Let's mimic BK exactly as requested: "tambahkan menu lapor pelanggaran seperti di panel guru bk" 
        // We will show violations reported by this Guru for now, or all? I will show all for transparency but maybe filtered?
        // Ah, let's just use getPelanggaranLengkap but filtered by pelapor_id if they only want to see their own?
        // Wait, Guru BK sees ALL. I will show ALL violations, or maybe only their own.
        // I'll show only their own to be safe and avoid clutter.
        
        $builder = $db->table('tb_pelanggaran_siswa');
        $builder->select('tb_pelanggaran_siswa.*, tb_siswa.nama as nama_siswa, tb_siswa.nis, tb_kategori_pelanggaran.nama_pelanggaran, tb_kategori_pelanggaran.poin');
        $builder->join('tb_siswa', 'tb_siswa.id = tb_pelanggaran_siswa.id_siswa');
        $builder->join('tb_kategori_pelanggaran', 'tb_kategori_pelanggaran.id = tb_pelanggaran_siswa.id_kategori');
        $builder->where('tb_pelanggaran_siswa.pelapor_id', $id_guru);
        $builder->where('tb_pelanggaran_siswa.pelapor_role', 'guru');
        $builder->where('tb_pelanggaran_siswa.id_tahun_ajaran', $id_tahun_ajaran);
        $builder->orderBy('tb_pelanggaran_siswa.tanggal', 'DESC');
        $riwayat = $builder->get()->getResultArray();
        
        $data = [
            'siswa' => $siswa,
            'kategori' => $kategori,
            'riwayat' => $riwayat
        ];
        
        return view('guru/pelanggaran/index', $data);
    }
    
    public function save()
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $pelanggaranModel = new \App\Models\PelanggaranSiswaModel();
        
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 1;
        
        $data = [
            'id_siswa' => $this->request->getPost('id_siswa'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'id_tahun_ajaran' => $id_tahun_ajaran,
            'pelapor_id' => session()->get('id'),
            'pelapor_role' => 'guru',
            'tanggal' => $this->request->getPost('tanggal') ?: date('Y-m-d'),
            'keterangan' => $this->request->getPost('keterangan')
        ];
        
        $pelanggaranModel->insert($data);
        return redirect()->to('/guru/pelanggaran')->with('success', 'Laporan pelanggaran berhasil disimpan.');
    }
    
    public function deletePelanggaran()
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $pelanggaranModel = new \App\Models\PelanggaranSiswaModel();
        $id = $this->request->getPost('id');
        
        if ($id) {
            $pelanggaranModel->delete($id);
            return redirect()->to('/guru/pelanggaran')->with('success', 'Data pelanggaran berhasil dihapus.');
        }
        
        return redirect()->to('/guru/pelanggaran');
    }
}
