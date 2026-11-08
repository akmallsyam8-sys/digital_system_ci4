<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbPengaturanApi extends Migration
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
            'nama_layanan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'Pesantren Pay (Web Pembayaran SPP)',
            ],
            'portal_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'api_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'api_key' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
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
        $this->forge->createTable('tb_pengaturan_api');

        // Insert initial configuration from existing environment / defaults
        $db = \Config\Database::connect();
        $db->table('tb_pengaturan_api')->insert([
            'nama_layanan' => 'Pesantren Pay (Web Pembayaran SPP)',
            'portal_url'   => 'https://bayaranpesantrennia.akademikynia.com/portal/siswa',
            'api_url'      => 'https://bayaranpesantrennia.akademikynia.com/api/v1',
            'api_key'      => 'pesantren_pay_api_secret_key_2026',
            'is_active'    => 1,
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('tb_pengaturan_api');
    }
}
