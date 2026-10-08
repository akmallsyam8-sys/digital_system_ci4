<?php

namespace App\Models;

use CodeIgniter\Model;

class PengawasPesertaModel extends Model
{
    protected $table            = 'tb_pengawas_peserta';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_kegiatan', 'id_guru'];

    // Dates
    protected $useTimestamps = false;
}
