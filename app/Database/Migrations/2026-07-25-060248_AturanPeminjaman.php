<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AturanPeminjaman extends Migration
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
            'batas_hari_pinjam' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 7,
            ],
            'denda_per_hari' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1000,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_aturan_peminjaman');
        
        // Insert default row
        $db = \Config\Database::connect();
        $db->table('tb_aturan_peminjaman')->insert([
            'batas_hari_pinjam' => 7,
            'denda_per_hari' => 1000
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('tb_aturan_peminjaman');
    }
}
