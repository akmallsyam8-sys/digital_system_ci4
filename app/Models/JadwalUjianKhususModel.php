<?php
namespace App\Models;
use CodeIgniter\Model;

class JadwalUjianKhususModel extends Model {
    protected $table = 'tb_jadwal_ujian_khusus';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_kelas', 'id_ujian', 'id_guru', 'id_tahun_ajaran'];
}
