<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbMasterHafalan extends Migration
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
            'kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true, // e.g. "Juz", "Surah"
            ],
            'nama_hafalan' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_master_hafalan');
    }

    public function down()
    {
        $this->forge->dropTable('tb_master_hafalan');
    }
}
