<?php
namespace App\Controllers\Siswa;

use App\Controllers\BaseController;

class Hexaco extends \App\Controllers\Siswa
{
    public function index()
    {
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $id = session()->get('id');

        $siswa = $db->table('tb_siswa')
                    ->select('tb_siswa.*, tb_kelas.nama_kelas')
                    ->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left')
                    ->where('tb_siswa.id', $id)
                    ->get()->getRowArray();

        $data = [
            'title' => 'Profil Karakter (HEXACO)',
            'siswa' => $siswa
        ];

        return view('siswa/hexaco', $data);
    }
}

