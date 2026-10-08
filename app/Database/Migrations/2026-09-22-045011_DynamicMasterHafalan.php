<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DynamicMasterHafalan extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        // 1. Tambah kolom di tb_jenis_hafalan
        $fieldsJenis = [
            'satuan_besar' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'default' => 'Juz',
                'after' => 'nama_jenis'
            ],
            'satuan_kecil' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => true,
                'default' => 'Halaman',
                'after' => 'satuan_besar'
            ]
        ];
        $this->forge->addColumn('tb_jenis_hafalan', $fieldsJenis);

        // 2. Rename tb_master_juz to tb_master_bagian
        $this->forge->renameTable('tb_master_juz', 'tb_master_bagian');

        // Rename kolom total_halaman -> total_satuan_kecil
        $fieldsBagian = [
            'total_halaman' => [
                'name' => 'total_satuan_kecil',
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0
            ]
        ];
        $this->forge->modifyColumn('tb_master_bagian', $fieldsBagian);

        // 3. Merombak tb_hafalan_siswa
        // Kosongkan dulu (karena foreign key dll)
        $db->table('tb_hafalan_siswa')->truncate();
        
        // Drop foreign key lama (CodeIgniter otomatis generate tb_hafalan_siswa_id_juz_foreign)
        try {
            $this->forge->dropForeignKey('tb_hafalan_siswa', 'tb_hafalan_siswa_id_juz_foreign');
        } catch (\Exception $e) {
            // ignore if not exists
        }

        $this->forge->dropColumn('tb_hafalan_siswa', 'id_juz');
        $this->forge->dropColumn('tb_hafalan_siswa', 'halaman_awal');
        $this->forge->dropColumn('tb_hafalan_siswa', 'halaman_akhir');

        $this->forge->addColumn('tb_hafalan_siswa', [
            'id_bagian' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'after' => 'id_tahun_ajaran'
            ],
            'satuan_awal' => [
                'type' => 'INT',
                'constraint' => 11,
                'after' => 'id_bagian'
            ],
            'satuan_akhir' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
                'after' => 'satuan_awal'
            ]
        ]);

        $this->forge->addForeignKey('id_bagian', 'tb_master_bagian', 'id', 'CASCADE', 'CASCADE');
        $this->forge->processIndexes('tb_hafalan_siswa');
    }

    public function down()
    {
        // Revert proses
        try {
            $this->forge->dropForeignKey('tb_hafalan_siswa', 'tb_hafalan_siswa_id_bagian_foreign');
        } catch (\Exception $e) { }

        $this->forge->dropColumn('tb_hafalan_siswa', 'id_bagian');
        $this->forge->dropColumn('tb_hafalan_siswa', 'satuan_awal');
        $this->forge->dropColumn('tb_hafalan_siswa', 'satuan_akhir');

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

        $fieldsBagian = [
            'total_satuan_kecil' => [
                'name' => 'total_halaman',
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0
            ]
        ];
        $this->forge->modifyColumn('tb_master_bagian', $fieldsBagian);
        $this->forge->renameTable('tb_master_bagian', 'tb_master_juz');
        
        $this->forge->dropColumn('tb_jenis_hafalan', 'satuan_besar');
        $this->forge->dropColumn('tb_jenis_hafalan', 'satuan_kecil');
    }
}
