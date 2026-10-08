<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class JenisHafalan extends Migration
{
    public function up()
    {
        // 1. Create tb_jenis_hafalan
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_jenis' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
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
        $this->forge->createTable('tb_jenis_hafalan');

        // Insert default data for "Al-Qur'an"
        $db = \Config\Database::connect();
        $db->table('tb_jenis_hafalan')->insert([
            'id' => 1,
            'nama_jenis' => "Al-Qur'an",
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // 2. Modify tb_master_juz
        // Add new columns first
        $newFields = [
            'id_jenis' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 1,
                'after' => 'id'
            ],
            'nama_bagian' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'default' => '',
                'after' => 'juz'
            ]
        ];
        $this->forge->addColumn('tb_master_juz', $newFields);

        // Rename 'juz' to 'urutan'
        $modifyFields = [
            'juz' => [
                'name' => 'urutan',
                'type' => 'INT',
                'constraint' => 11,
            ]
        ];
        $this->forge->modifyColumn('tb_master_juz', $modifyFields);
        
        // Update existing data to have nama_bagian = "Juz " + urutan
        $db->query("UPDATE tb_master_juz SET nama_bagian = CONCAT('Juz ', urutan), id_jenis = 1");
    }

    public function down()
    {
        // Revert tb_master_juz
        $fields = [
            'urutan' => [
                'name' => 'juz',
                'type' => 'INT',
                'constraint' => 11,
            ]
        ];
        $this->forge->modifyColumn('tb_master_juz', $fields);
        $this->forge->dropColumn('tb_master_juz', 'id_jenis');
        $this->forge->dropColumn('tb_master_juz', 'nama_bagian');

        // Drop tb_jenis_hafalan
        $this->forge->dropTable('tb_jenis_hafalan');
    }
}
