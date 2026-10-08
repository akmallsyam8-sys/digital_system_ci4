<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbNilaiSiswa extends Migration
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
            'id_siswa' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_kelas' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_mapel' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_guru' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'jenis_nilai' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'nilai' => [
                'type'       => 'FLOAT',
                'default'    => 0,
            ],
            'semester' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'tahun_ajaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'created_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
            'updated_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_nilai_siswa');
    }

    public function down()
    {
        $this->forge->dropTable('tb_nilai_siswa');
    }
}
