<?php
namespace App\Controllers\Pendidikan;

use App\Controllers\BaseController;

class HistoriRaport extends \App\Controllers\Pendidikan
{
    public function index()
    {
        if ($redirect = $this->requirePendidikan()) { return $redirect; }

        $db = \Config\Database::connect();

        $siswa = $db->table('tb_siswa')->orderBy('nama', 'ASC')->get()->getResultArray();
        $arsip_all = $db->table('tb_rapor_digital')->orderBy('id', 'DESC')->get()->getResultArray();

        $arsip_by_siswa = [];
        foreach ($arsip_all as $a) {
            $arsip_by_siswa[$a['id_siswa']][] = $a;
        }

        // Only show students who have archives, or show all? 
        // Showing all students is fine, but they can be filtered.
        foreach ($siswa as &$s) {
            $s['arsip'] = $arsip_by_siswa[$s['id']] ?? [];
        }

        $data = [
            'siswa' => $siswa
        ];

        return view('pendidikan/histori_raport/index', $data);
    }

    public function detail($id_rapor_digital)
    {
        if ($redirect = $this->requirePendidikan()) { return $redirect; }
        
        $db = \Config\Database::connect();
        
        $rapor = $db->table('tb_rapor_digital')->where('id', $id_rapor_digital)->get()->getRowArray();
        if (!$rapor) {
            return redirect()->to('pendidikan/histori_raport')->with('error', 'Data rapor tidak ditemukan.');
        }
        
        $decoded = json_decode($rapor['data_nilai_json'], true);
        
        // Cek apakah JSON menggunakan format baru (lengkap dari RaportService)
        if (is_array($decoded) && isset($decoded['rekap_nilai'])) {
            $data = $decoded;
            $data['is_history'] = true;
            // Gunakan view rapor utama agar sama persis
            return view('pendidikan/raport/detail', $data);
        }
        
        // Jika format lama (hanya rekap nilai saja)
        $siswa = $db->table('tb_siswa')->where('id', $rapor['id_siswa'])->get()->getRowArray();
        $kelas = $db->table('tb_kelas')->where('id', $rapor['id_kelas'])->get()->getRowArray();
        
        $data = [
            'rapor' => $rapor,
            'siswa' => $siswa,
            'kelas' => $kelas,
            'is_history' => true
        ];
        
        return view('pendidikan/histori_raport/detail_full', $data);
    }
}
