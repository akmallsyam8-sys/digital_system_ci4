<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddResetToPengaturanPresensi extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tb_pengaturan_presensi', [
            'jam_reset' => [
                'type' => 'TIME',
                'null' => false,
                'default' => '18:00:00'
            ],
            'last_reset_date' => [
                'type' => 'DATE',
                'null' => true
            ]
        ]);
        
        // update existing rows if any
        $db = \Config\Database::connect();
        $db->table('tb_pengaturan_presensi')->update([
            'jam_reset' => '18:00:00',
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tb_pengaturan_presensi', ['jam_reset', 'last_reset_date']);
    }
}
