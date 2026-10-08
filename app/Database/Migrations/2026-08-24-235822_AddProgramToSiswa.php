<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProgramToSiswa extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tb_siswa', [
            'program' => [
                'type'       => 'ENUM',
                'constraint' => ['tahfidz', 'kitab'],
                'null'       => true,
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tb_siswa', 'program');
    }
}
