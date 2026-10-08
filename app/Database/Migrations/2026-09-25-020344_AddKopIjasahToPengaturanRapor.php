<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKopIjasahToPengaturanRapor extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tb_pengaturan_rapor', [
            'kop_ijasah' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tb_pengaturan_rapor', 'kop_ijasah');
    }
}
