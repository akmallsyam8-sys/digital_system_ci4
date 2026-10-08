<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterSiswaProgram extends Migration
{
    public function up()
    {
        // Add id_program
        $this->forge->addColumn('tb_siswa', [
            'id_program' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ]
        ]);

        // We could map existing enum values to id_program here if we had data,
        // but since we just added 'program' and there's no data yet, it's fine.
        $db = \Config\Database::connect();
        $db->query("UPDATE tb_siswa SET id_program = 1 WHERE program = 'tahfidz'");
        $db->query("UPDATE tb_siswa SET id_program = 2 WHERE program = 'kitab'");

        $this->forge->dropColumn('tb_siswa', 'program');
    }

    public function down()
    {
        $this->forge->addColumn('tb_siswa', [
            'program' => [
                'type'       => 'ENUM',
                'constraint' => ['tahfidz', 'kitab'],
                'null'       => true,
            ]
        ]);
        
        $db = \Config\Database::connect();
        $db->query("UPDATE tb_siswa SET program = 'tahfidz' WHERE id_program = 1");
        $db->query("UPDATE tb_siswa SET program = 'kitab' WHERE id_program = 2");

        $this->forge->dropColumn('tb_siswa', 'id_program');
    }
}
