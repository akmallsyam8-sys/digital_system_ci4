<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class ArsipRapor extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireRole(['admin', 'pendidikan'])) { return $redirect; }

        $db = \Config\Database::connect();
        
        helper('tahun');
        $tahun_aktif = get_tahun_aktif();
        if (!$tahun_aktif) {
            return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $nama_tahun = $tahun_aktif['nama_tahun'];
        $semester = $tahun_aktif['semester'];

        $kelas_list = $db->table('tb_kelas')
                         ->select('tb_kelas.*, tb_guru.nama as nama_wali')
                         ->join('tb_guru', 'tb_guru.id = tb_kelas.id_wali_kelas', 'left')
                         ->orderBy('tingkat', 'ASC')
                         ->orderBy('nama_kelas', 'ASC')
                         ->get()->getResultArray();

        // Cek status arsip per kelas
        foreach ($kelas_list as &$k) {
            $count = $db->table('tb_rapor_digital')
                        ->where('id_kelas', $k['id'])
                        ->where('tahun_ajaran', $nama_tahun)
                        ->where('semester', $semester)
                        ->countAllResults();
            $k['is_archived'] = $count > 0;
            $k['jumlah_siswa_diarsipkan'] = $count;
        }

        return view('admin/arsip_rapor/index', [
            'title' => 'Arsip Rapor',
            'kelas_list' => $kelas_list,
            'tahun_aktif' => $tahun_aktif
        ]);
    }

    public function proses_arsip($id_kelas)
    {
        if ($redirect = $this->requireRole(['admin', 'pendidikan'])) { return $redirect; }

        $db = \Config\Database::connect();
        
        helper('tahun');
        $tahun_aktif = get_tahun_aktif();
        if (!$tahun_aktif) {
            return redirect()->back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $nama_tahun = $tahun_aktif['nama_tahun'];
        $semester = $tahun_aktif['semester'];

        // Get class and students
        $kelas = $db->table('tb_kelas')->where('id', $id_kelas)->get()->getRowArray();
        if (!$kelas) return redirect()->back()->with('error', 'Kelas tidak ditemukan.');

        $siswa_list = $db->table('tb_siswa')->where('id_kelas', $id_kelas)->get()->getResultArray();
        if (empty($siswa_list)) {
            return redirect()->back()->with('error', 'Tidak ada siswa di kelas ini.');
        }

        $pengaturanModel = new \App\Models\PengaturanRaporModel();
        $pengaturan = $pengaturanModel->getPengaturan();
        $b_kuis = $pengaturan['bobot_kuis'] / 100;
        $b_uas = $pengaturan['bobot_uas'] / 100;
        $b_poin = $pengaturan['bobot_poin'] / 100;

        $db->transStart();

        // Hapus arsip lama untuk kelas, tahun ajaran, dan semester ini jika sudah ada
        $db->table('tb_rapor_digital')
           ->where('id_kelas', $id_kelas)
           ->where('tahun_ajaran', $nama_tahun)
           ->where('semester', $semester)
           ->delete();

        foreach ($siswa_list as $s) {
            $id_siswa = $s['id'];
            
            // Ambil seluruh data dari RaportService untuk menjamin kelengkapan
            $full_rapor_data = \App\Libraries\RaportService::getRaportData($id_siswa);
            
            // Tambahkan juga catatan ke dalam full_rapor_data untuk jaga-jaga
            $catatan_text = $full_rapor_data['catatan'] ?? '';

            $data_insert = [
                'id_siswa' => $id_siswa,
                'id_kelas' => $id_kelas,
                'tahun_ajaran' => $nama_tahun,
                'semester' => $semester,
                'data_nilai_json' => json_encode($full_rapor_data),
                'catatan_wali_kelas' => $catatan_text
            ];

            $db->table('tb_rapor_digital')->insert($data_insert);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal mengarsipkan rapor. Terjadi kesalahan database.');
        }

        return redirect()->back()->with('success', 'Rapor kelas ' . esc($kelas['nama_kelas']) . ' berhasil diarsipkan!');
    }
}
