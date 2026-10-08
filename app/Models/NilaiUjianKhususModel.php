<?php
namespace App\Models;
use CodeIgniter\Model;

class NilaiUjianKhususModel extends Model {
    protected $table = 'tb_nilai_ujian_khusus';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_siswa', 'id_jadwal_ujian', 'nilai', 'semester', 'tahun_ajaran'];
}
