<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterBagianModel extends Model
{
    protected $table = 'tb_master_bagian';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_jenis',
        'urutan',
        'nama_bagian',
        'total_satuan_kecil'
    ];
    protected $useTimestamps = false;
}
