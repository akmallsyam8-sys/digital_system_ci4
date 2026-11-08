<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSmartPayToPengaturanApi extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        $exists = $db->table('tb_pengaturan_api')->where('id', 2)->countAllResults();
        if ($exists == 0) {
            $db->table('tb_pengaturan_api')->insert([
                'id'           => 2,
                'nama_layanan' => 'SmartPay (Uang Saku & Saldo Jajan)',
                'portal_url'   => 'http://localhost/belanja_rfid_limit_transfer_tokokhusus/public/portal/saldo',
                'api_url'      => '',
                'api_key'      => '',
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();
        $db->table('tb_pengaturan_api')->where('id', 2)->delete();
    }
}
