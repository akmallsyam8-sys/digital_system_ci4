<?php
namespace App\Controllers;
class TestDb extends BaseController {
    public function index() {
        $db = \Config\Database::connect();
        $t = $db->table('tb_tahun_ajaran')->get()->getResultArray();
        $r = $db->table('tb_rapor_digital')->get()->getResultArray();
        echo "<pre>";
        echo "Tahun Ajaran:\n";
        print_r($t);
        echo "\nRapor Digital:\n";
        print_r($r);
        echo "</pre>";
    }
}
