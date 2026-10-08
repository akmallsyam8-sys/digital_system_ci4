<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIdTahunAjaranToTbPelanggaranSiswa extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tb_pelanggaran_siswa', [
            'id_tahun_ajaran' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
                'default'    => 1, // Assuming at least 1 semester exists
                'after'      => 'id_kategori',
            ]
        ]);
        
        // Add foreign key
        $this->forge->addForeignKey('id_tahun_ajaran', 'tb_tahun_ajaran', 'id', 'CASCADE', 'CASCADE');
        $this->forge->processIndexes('tb_pelanggaran_siswa');
    }

    public function down()
    {
        $this->forge->dropForeignKey('tb_pelanggaran_siswa', 'tb_pelanggaran_siswa_id_tahun_ajaran_foreign');
        $this->forge->dropColumn('tb_pelanggaran_siswa', 'id_tahun_ajaran');
    }
}
