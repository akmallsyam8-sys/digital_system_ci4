<?php
namespace App\Controllers\Siswa;
use App\Controllers\BaseController;

class Rapor extends \App\Controllers\Siswa {
    public function index() {
        if ($redirect = $this->requireSiswa()) { return $redirect; }

        $id_siswa = session()->get('id');
        $data = \App\Libraries\RaportService::getRaportData($id_siswa);
        
        if (!$data) {
            return redirect()->to('siswa')->with('error', 'Data rapor tidak ditemukan.');
        }

        return view('siswa/rapor', $data);
    }

    public function history()
    {
        if ($redirect = $this->requireSiswa()) { return $redirect; }

        $db = \Config\Database::connect();
        $id_siswa = session()->get('id');
        
        $siswa = $db->table('tb_siswa')->where('id', $id_siswa)->get()->getRowArray();
        
        $history = $db->table('tb_rapor_digital')
            ->select('tb_rapor_digital.*, tb_kelas.nama_kelas AS kelas')
            ->join('tb_kelas', 'tb_kelas.id = tb_rapor_digital.id_kelas', 'left')
            ->where('id_siswa', $id_siswa)
            ->orderBy('id', 'DESC')
            ->get()->getResultArray();
            
        return view('siswa/history_rapor', [
            'siswa' => $siswa,
            'history' => $history
        ]);
    }

    public function history_detail($id_rapor_digital)
    {
        if ($redirect = $this->requireSiswa()) { return $redirect; }
        
        $db = \Config\Database::connect();
        $id_siswa = session()->get('id');
        
        $rapor = $db->table('tb_rapor_digital')->where('id', $id_rapor_digital)->where('id_siswa', $id_siswa)->get()->getRowArray();
        if (!$rapor) {
            return redirect()->to('siswa/rapor/history')->with('error', 'Data rapor tidak ditemukan.');
        }
        
        $decoded = json_decode($rapor['data_nilai_json'], true);
        
        if (is_array($decoded) && isset($decoded['rekap_nilai'])) {
            $data = $decoded;
            $data['is_history'] = true;
            return view('siswa/rapor', $data);
        }
        
        $siswa = $db->table('tb_siswa')->where('id', $id_siswa)->get()->getRowArray();
        $kelas = $db->table('tb_kelas')->where('id', $rapor['id_kelas'])->get()->getRowArray();
        
        $data = [
            'rapor' => $rapor,
            'siswa' => $siswa,
            'kelas' => $kelas,
            'is_history' => true
        ];
        
        return view('siswa/history_detail_full', $data);
    }
}