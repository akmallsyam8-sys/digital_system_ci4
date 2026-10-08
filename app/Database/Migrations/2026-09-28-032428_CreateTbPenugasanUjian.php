<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbPenugasanUjian extends Migration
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
            'id_guru' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'id_kelas' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'id_mapel' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'tahun_ajaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'semester' => [
                'type'       => 'ENUM',
                'constraint' => ['Ganjil', 'Genap'],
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
        
        // Foreign keys for relational integrity
        $this->forge->addForeignKey('id_guru', 'tb_guru', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_kelas', 'tb_kelas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_mapel', 'tb_mata_pelajaran', 'id', 'CASCADE', 'CASCADE');
        
        $this->forge->createTable('tb_penugasan_ujian');
    }

    public function down()
    {
        $this->forge->dropTable('tb_penugasan_ujian');
    }
}
