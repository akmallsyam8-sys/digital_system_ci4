<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropCatatanFromTbHafalanSiswa extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('tb_hafalan_siswa', 'catatan');
    }

    public function down()
    {
        $this->forge->addColumn('tb_hafalan_siswa', [
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ]
        ]);
    }
}
