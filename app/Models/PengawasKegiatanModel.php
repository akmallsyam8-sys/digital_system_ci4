<?php

namespace App\Models;

use CodeIgniter\Model;

class PengawasKegiatanModel extends Model
{
    protected $table            = 'tb_pengawas_kegiatan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_kegiatan', 'hari', 'jam_mulai', 'jam_selesai', 'id_tahun_ajaran'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
