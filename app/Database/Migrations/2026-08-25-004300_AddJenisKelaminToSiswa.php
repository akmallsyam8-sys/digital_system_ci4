<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddJenisKelaminToSiswa extends Migration
{
    public function up()
    {
        $fields = [
            'jenis_kelamin' => [
                'type'       => 'ENUM',
                'constraint' => ['L', 'P'],
                'default'    => 'L',
                'after'      => 'nama',
            ],
        ];

        $this->forge->addColumn('tb_siswa', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('tb_siswa', 'jenis_kelamin');
    }
}
