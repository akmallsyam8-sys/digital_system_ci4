<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterTbAgendaIbadah extends Migration
{
    public function up()
    {
        $fields = [
            'kategori' => [
                'type' => 'ENUM',
                'constraint' => ['sholat', 'kegiatan'],
                'default' => 'sholat',
                'after' => 'nama_agenda'
            ],
            'frekuensi' => [
                'type' => 'ENUM',
                'constraint' => ['harian', 'mingguan', 'bulanan', 'insidental'],
                'default' => 'harian',
                'after' => 'kategori'
            ],
            'hari' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
                'null' => true,
                'after' => 'frekuensi'
            ],
            'tanggal' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'hari'
            ]
        ];

        $this->forge->addColumn('tb_agenda_ibadah', $fields);
        
        // Remove tipe if it's there
        if ($this->db->fieldExists('tipe', 'tb_agenda_ibadah')) {
            $this->forge->dropColumn('tb_agenda_ibadah', 'tipe');
        }
    }

    public function down()
    {
        $this->forge->dropColumn('tb_agenda_ibadah', 'kategori');
        $this->forge->dropColumn('tb_agenda_ibadah', 'frekuensi');
        $this->forge->dropColumn('tb_agenda_ibadah', 'hari');
        $this->forge->dropColumn('tb_agenda_ibadah', 'tanggal');
        
        $fields = [
            'tipe' => [
                'type' => 'ENUM',
                'constraint' => ['wajib', 'sunnah'],
                'default' => 'wajib',
                'after' => 'jam_selesai'
            ]
        ];
        $this->forge->addColumn('tb_agenda_ibadah', $fields);
    }
}
