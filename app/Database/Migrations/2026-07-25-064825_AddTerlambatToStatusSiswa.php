<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTerlambatToStatusSiswa extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $db->query("ALTER TABLE tb_presensi_siswa MODIFY COLUMN status ENUM('hadir', 'izin', 'sakit', 'bolos', 'alpa', 'terlambat') DEFAULT 'hadir'");
    }

    public function down()
    {
        // down logic if needed
    }
}
