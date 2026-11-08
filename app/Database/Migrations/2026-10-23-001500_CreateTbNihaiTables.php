<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbNihaiTables extends Migration
{
    public function up()
    {
        // 1. tb_nihai_periode
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_tahun_ajaran' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'id_program' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'nama_periode' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'nama_periode_arab' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'tgl_mulai' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'tgl_selesai' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'tgl_titimangsa' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'tempat_titimangsa' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'default'    => 'Ciamis',
            ],
            'nama_pimpinan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'default'    => 'Pimpinan Pondok Pesantren',
            ],
            'nip_pimpinan' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'format_nomor_syahadah' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'default'    => '{NO}/PONTREN-NI/NIHAI/{TAHUN}',
            ],
            'min_total_poin_lulus' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'default'    => 600.00,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Aktif', 'Selesai'],
                'default'    => 'Aktif',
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
        $this->forge->createTable('tb_nihai_periode', true);

        // 2. tb_nihai_predikat
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_periode' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nama_predikat' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'nama_predikat_arab' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'min_poin' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'default'    => 0.00,
            ],
            'max_poin' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'default'    => 0.00,
            ],
            'status_kelulusan' => [
                'type'       => 'ENUM',
                'constraint' => ['Lulus', 'Tidak Lulus'],
                'default'    => 'Lulus',
            ],
            'keterangan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'urutan' => [
                'type'       => 'INT',
                'constraint' => 5,
                'default'    => 1,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_nihai_predikat', true);

        // 3. tb_nihai_ujian
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_periode' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nama_ujian' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'nama_ujian_arab' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'id_guru_penguji' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'batas_waktu' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'kkm' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'default'    => 60.00,
            ],
            'urutan' => [
                'type'       => 'INT',
                'constraint' => 5,
                'default'    => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_nihai_ujian', true);

        // 4. tb_nihai_kriteria
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_ujian' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nama_kriteria' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'nama_kriteria_arab' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'bobot' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'default'    => 100.00,
            ],
            'urutan' => [
                'type'       => 'INT',
                'constraint' => 5,
                'default'    => 1,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_nihai_kriteria', true);

        // 5. tb_nihai_peserta
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_periode' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_siswa' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'nomor_syahadah' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'total_poin_akhir' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'default'    => 0.00,
            ],
            'rata_rata_akhir' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'default'    => 0.00,
            ],
            'id_predikat' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'status_kelulusan' => [
                'type'       => 'ENUM',
                'constraint' => ['Lulus', 'Tidak Lulus', 'Belum Lengkap'],
                'default'    => 'Belum Lengkap',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['id_periode', 'id_siswa']);
        $this->forge->createTable('tb_nihai_peserta', true);

        // 6. tb_nihai_nilai
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_peserta' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_ujian' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_kriteria' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nilai' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'default'    => 0.00,
            ],
            'catatan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'diinput_oleh' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'waktu_input' => [
                'type' => 'DATETIME',
                'null' => true,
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
        $this->forge->addKey(['id_peserta', 'id_kriteria']);
        $this->forge->createTable('tb_nihai_nilai', true);

        // 7. tb_nihai_nilai_ujian (Akumulasi nilai akhir per ujian)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_peserta' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_ujian' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nilai_akhir_ujian' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'default'    => 0.00,
            ],
            'status_ujian' => [
                'type'       => 'ENUM',
                'constraint' => ['Sudah Ujian', 'Tidak Ikut'],
                'default'    => 'Sudah Ujian',
            ],
            'catatan_penguji' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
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
        $this->forge->addKey(['id_peserta', 'id_ujian']);
        $this->forge->createTable('tb_nihai_nilai_ujian', true);

        // 8. tb_nihai_pengaturan (Pengaturan Dokumen Global Terpusat)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kop_image' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'watermark_image' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'satuan_pendidikan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'default'    => 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah',
            ],
            'nama_pimpinan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'default'    => 'Pimpinan Pondok Pesantren',
            ],
            'jabatan_pimpinan' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
                'default'    => 'Pengasuh Pondok Pesantren',
            ],
            'nip_pimpinan' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'tempat_titimangsa' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'default'    => 'Bogor',
            ],
            'tgl_mulai_ujian' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'tgl_selesai_ujian' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'teks_pembuka_skl' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'teks_pernyataan_skl' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'teks_penutup_skl' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_nihai_pengaturan', true);

        // Insert row default pengaturan jika belum ada
        $db = \Config\Database::connect();
        $check = $db->table('tb_nihai_pengaturan')->where('id', 1)->get()->getRowArray();
        if (!$check) {
            $db->table('tb_nihai_pengaturan')->insert([
                'id'                  => 1,
                'satuan_pendidikan'   => 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah',
                'nama_pimpinan'       => 'K.H. Pimpinan Pondok Pesantren',
                'jabatan_pimpinan'    => 'Pengasuh Pondok Pesantren',
                'tempat_titimangsa'   => 'Bogor',
                'teks_pembuka_skl'    => 'Yang bertanda tangan di bawah ini, Pengasuh / Pimpinan Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah Leuwiliang, Bogor, Jawa Barat, dengan ini menerangkan bahwa santri yang tersebut di bawah ini:',
                'teks_pernyataan_skl' => "Adalah benar telah mengikuti dan SELESAI menempuh seluruh rangkaian Ujian Akhir Pondok (Imtihan Niha'i) baik lisan (syafahi) maupun tulis (tahriri) tahun ajaran {TAHUN_AJARAN} yang diselenggarakan {RENTANG_TANGGAL}.",
                'teks_penutup_skl'    => 'Demikian Surat Keterangan Nilai Ujian Akhir ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
                'updated_at'          => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('tb_nihai_pengaturan', true);
        $this->forge->dropTable('tb_nihai_nilai_ujian', true);
        $this->forge->dropTable('tb_nihai_nilai', true);
        $this->forge->dropTable('tb_nihai_peserta', true);
        $this->forge->dropTable('tb_nihai_kriteria', true);
        $this->forge->dropTable('tb_nihai_ujian', true);
        $this->forge->dropTable('tb_nihai_predikat', true);
        $this->forge->dropTable('tb_nihai_periode', true);
    }
}
