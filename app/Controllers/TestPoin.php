<?php

namespace App\Controllers;

use Config\Database;

class TestPoin extends BaseController
{
    public function index()
    {
        $db = Database::connect();
        $siswa = $db->table('tb_siswa')->orderBy('id', 'ASC')->get()->getRowArray();
        if ($siswa) {
            require_once APPPATH . 'Helpers/poin_helper.php';
            echo json_encode(hitung_poin_santri($siswa['id'], 1));
        }
    }
}
