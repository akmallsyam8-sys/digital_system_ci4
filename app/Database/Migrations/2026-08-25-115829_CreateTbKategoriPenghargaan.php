<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbKategoriPenghargaan extends Migration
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
            'nama_penghargaan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'poin' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'keterangan' => [
                'type'       => 'TEXT',
                'null'       => true,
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
        $this->forge->createTable('tb_kategori_penghargaan');
    }

    public function down()
    {
        $this->forge->dropTable('tb_kategori_penghargaan');
    }
}

