<?php

namespace App\Controllers\Siswa;

use App\Models\HafalanModel;

class Hafalan extends \App\Controllers\Siswa
{
    public function index()
    {
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }
        
        $id_siswa = session()->get('id');
        
        helper('poin');
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 0;

        if (!$id_siswa) {
            return redirect()->to('/login');
        }

        $hafalanModel = new HafalanModel();
        $hafalan = $hafalanModel->getHafalanSiswa($id_siswa);

        // Ambil data siswa untuk mengetahui id_program
        $db = \Config\Database::connect();
        $siswa = $db->table('tb_siswa')->where('id', $id_siswa)->get()->getRowArray();
        
        $jenis_hafalan = [];
        $master_bagian_by_jenis = [];
        $progress = [];

        if ($siswa && !empty($siswa['id_program'])) {
            // Ambil jenis hafalan sesuai program siswa
            $jenis_hafalan = $db->table('tb_program_hafalan')
                                ->select('tb_jenis_hafalan.*')
                                ->join('tb_jenis_hafalan', 'tb_jenis_hafalan.id = tb_program_hafalan.id_jenis')
                                ->where('tb_program_hafalan.id_program', $siswa['id_program'])
                                ->groupStart()
                                    ->where('tb_program_hafalan.id_kelas', 0)
                                    ->orWhere('tb_program_hafalan.id_kelas', null)
                                    ->orWhere('tb_program_hafalan.id_kelas', $siswa['id_kelas'])
                                ->groupEnd()
                                ->orderBy('tb_jenis_hafalan.id', 'ASC')
                                ->get()->getResultArray();
                                
            $master_bagian = $db->table('tb_master_bagian')->orderBy('urutan', 'ASC')->get()->getResultArray();

            foreach ($master_bagian as $j) {
                $master_bagian_by_jenis[$j['id_jenis']][] = $j;
            }

            // Hitung progress
            foreach ($hafalan as $h) {
                $j = $h['id_bagian']; 
                if (!isset($progress[$j])) {
                    $progress[$j] = 0;
                }
                $progress[$j] += ((int)$h['satuan_akhir'] - (int)$h['satuan_awal'] + 1);
            }
        }

        $data = [
            'title' => 'Riwayat & Progress Hafalan',
            'siswa' => $siswa,
            'hafalan' => $hafalan,
            'jenis_hafalan' => $jenis_hafalan,
            'master_bagian_by_jenis' => $master_bagian_by_jenis,
            'progress' => (object)$progress
        ];

        return view('siswa/hafalan', $data);
    }
}
