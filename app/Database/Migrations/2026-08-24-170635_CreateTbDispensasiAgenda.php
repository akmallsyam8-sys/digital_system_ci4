<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbDispensasiAgenda extends Migration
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
            'tanggal_mulai' => [
                'type' => 'DATE',
            ],
            'tanggal_selesai' => [
                'type' => 'DATE',
            ],
            'alasan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'id_guru_bk' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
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
        $this->forge->addForeignKey('id_guru_bk', 'tb_gurubk', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('tb_dispensasi_agenda');
    }

    public function down()
    {
        $this->forge->dropTable('tb_dispensasi_agenda');
    }
}
