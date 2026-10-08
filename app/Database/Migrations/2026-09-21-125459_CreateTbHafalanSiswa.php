<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbHafalanSiswa extends Migration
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
            ],
            'id_guru' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'id_tahun_ajaran' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 1,
            ],
            'tanggal' => [
                'type' => 'DATE',
            ],
            'surah_juz' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'ayat_halaman' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'predikat_nilai' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->addForeignKey('id_siswa', 'tb_siswa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_guru', 'tb_guru', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('tb_hafalan_siswa');
    }

    public function down()
    {
        $this->forge->dropTable('tb_hafalan_siswa');
    }
}
