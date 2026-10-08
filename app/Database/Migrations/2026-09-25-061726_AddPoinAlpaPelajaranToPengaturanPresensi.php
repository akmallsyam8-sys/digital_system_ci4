<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPoinAlpaPelajaranToPengaturanPresensi extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tb_pengaturan_presensi', [
            'poin_alpa_pelajaran' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
                'default' => 1,
                'after' => 'poin_alpa_kegiatan'
            ],
            'is_mesin_pelajaran_active' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
                'default' => 1,
                'after' => 'is_mesin_kegiatan_active'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tb_pengaturan_presensi', 'poin_alpa_pelajaran');
        $this->forge->dropColumn('tb_pengaturan_presensi', 'is_mesin_pelajaran_active');
    }
}
