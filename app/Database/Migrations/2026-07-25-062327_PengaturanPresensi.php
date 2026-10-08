<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PengaturanPresensi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'jam_masuk' => [
                'type'       => 'TIME',
                'null'       => false,
            ],
            'jam_pulang' => [
                'type'       => 'TIME',
                'null'       => false,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_pengaturan_presensi');

        // Insert default rule
        $db = \Config\Database::connect();
        $db->table('tb_pengaturan_presensi')->insert([
            'jam_masuk'  => '07:00:00',
            'jam_pulang' => '15:00:00',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('tb_pengaturan_presensi');
    }
}
