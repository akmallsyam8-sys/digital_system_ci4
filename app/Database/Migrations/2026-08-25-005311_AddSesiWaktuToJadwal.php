<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSesiWaktuToJadwal extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tb_jadwal_mengajar', [
            'sesi_waktu' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tb_jadwal_mengajar', 'sesi_waktu');
    }
}
