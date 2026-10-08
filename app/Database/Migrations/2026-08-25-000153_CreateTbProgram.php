<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbProgram extends Migration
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
            'nama_program' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_program');
        
        // Insert default programs
        $db = \Config\Database::connect();
        $db->table('tb_program')->insertBatch([
            ['nama_program' => 'Tahfidz'],
            ['nama_program' => 'Kitab'],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('tb_program');
    }
}
