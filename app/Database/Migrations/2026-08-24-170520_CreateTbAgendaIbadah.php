<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbAgendaIbadah extends Migration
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
            'nama_agenda' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'jam_mulai' => [
                'type' => 'TIME',
            ],
            'jam_selesai' => [
                'type' => 'TIME',
            ],
            'tipe' => [
                'type'       => 'ENUM',
                'constraint' => ['sholat', 'kegiatan_lain'],
                'default'    => 'sholat',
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
        $this->forge->createTable('tb_agenda_ibadah');
    }

    public function down()
    {
        $this->forge->dropTable('tb_agenda_ibadah');
    }
}
