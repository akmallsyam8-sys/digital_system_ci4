<?php
namespace App\Controllers;
class TestPoint extends BaseController
{
    public function index()
    {
        helper('poin');
        $db = \Config\Database::connect();
        
        $tahunRows = $db->table('tb_tahun_ajaran')->get()->getResultArray();
        
        $results = [];
        $siswa = $db->table('tb_siswa')->limit(1)->get()->getRowArray();
        
        if($siswa) {
            foreach($tahunRows as $ta) {
                $results["TA_" . $ta['id']] = hitung_poin_santri($siswa['id'], $ta['id']);
            }
        }
        
        return $this->response->setJSON(['siswa' => $siswa['nama'], 'results' => $results]);
    }
}
