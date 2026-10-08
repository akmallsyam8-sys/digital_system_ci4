<?php
namespace App\Models;
use CodeIgniter\Model;

class MasterUjianKhususModel extends Model {
    protected $table = 'tb_master_ujian_khusus';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_ujian', 'nama_ujian_arab', 'kategori_ujian', 'kkm'];
}
