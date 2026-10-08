<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RefactorHafalanForTahfidz extends Migration
{
    public function up()
    {
        // 1. Drop tb_master_hafalan
        $this->forge->dropTable('tb_master_hafalan', true);

        // 2. Create tb_master_juz
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'juz' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'total_halaman' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_master_juz');

        // 3. Alter tb_hafalan_siswa
        // Before dropping columns, let's empty the table since it's just dummy data and changing types is messy if data exists.
        $db = \Config\Database::connect();
        $db->table('tb_hafalan_siswa')->truncate();

        $this->forge->dropColumn('tb_hafalan_siswa', 'surah_juz');
        $this->forge->dropColumn('tb_hafalan_siswa', 'ayat_halaman');

        $this->forge->addColumn('tb_hafalan_siswa', [
            'id_juz' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'after' => 'id_tahun_ajaran'
            ],
            'halaman_awal' => [
                'type' => 'INT',
                'constraint' => 11,
                'after' => 'id_juz'
            ],
            'halaman_akhir' => [
                'type' => 'INT',
                'constraint' => 11,
                'after' => 'halaman_awal'
            ]
        ]);
        
        $this->forge->addForeignKey('id_juz', 'tb_master_juz', 'id', 'CASCADE', 'CASCADE');
        $this->forge->processIndexes('tb_hafalan_siswa');
    }

    public function down()
    {
        // For simplicity, we don't fully reverse it, just drop the new master.
        $this->forge->dropTable('tb_master_juz');
    }
}
