<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisHafalanModel extends Model
{
    protected $table = 'tb_jenis_hafalan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_jenis',
        'satuan_besar',
        'satuan_kecil',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;
}
