<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterJadwalForMultiple extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        $fields = [
            'id_mapel' => [
                'name' => 'id_mapel',
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true
            ],
            'id_kelas' => [
                'name' => 'id_kelas',
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true
            ]
        ];

        $this->forge->modifyColumn('tb_jadwal_mengajar', $fields);
    }

    public function down()
    {
        // Reverting this might be lossy if there are multiple IDs
        $fields = [
            'id_mapel' => [
                'name' => 'id_mapel',
                'type' => 'INT',
                'constraint' => 11,
                'null' => false
            ],
            'id_kelas' => [
                'name' => 'id_kelas',
                'type' => 'INT',
                'constraint' => 11,
                'null' => false
            ]
        ];

        $this->forge->modifyColumn('tb_jadwal_mengajar', $fields);
    }
}
