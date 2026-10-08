<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProgramToKelasMapel extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        if (!$db->fieldExists('id_program', 'tb_kelas')) {
            $this->forge->addColumn('tb_kelas', [
                'id_program' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ]
            ]);
        }

        if (!$db->fieldExists('id_program', 'tb_mata_pelajaran')) {
            $this->forge->addColumn('tb_mata_pelajaran', [
                'id_program' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ]
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('tb_kelas', 'id_program');
        $this->forge->dropColumn('tb_mata_pelajaran', 'id_program');
    }
}
