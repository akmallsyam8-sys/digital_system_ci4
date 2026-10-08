<?php

namespace App\Models;

use CodeIgniter\Model;

class PengawasAbsensiModel extends Model
{
    protected $table            = 'tb_pengawas_absensi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_kegiatan', 'id_guru', 'tanggal', 'status', 'waktu_absen'];

    // Dates
    protected $useTimestamps = false;
}
