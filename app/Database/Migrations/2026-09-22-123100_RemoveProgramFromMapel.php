<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveProgramFromMapel extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        if ($db->fieldExists('id_program', 'tb_mata_pelajaran')) {
            $this->forge->dropColumn('tb_mata_pelajaran', 'id_program');
        }
    }

    public function down()
    {
        $this->forge->addColumn('tb_mata_pelajaran', [
            'id_program' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true
            ]
        ]);
    }
}
