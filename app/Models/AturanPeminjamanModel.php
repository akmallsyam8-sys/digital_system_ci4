<?php

namespace App\Models;

use CodeIgniter\Model;

class AturanPeminjamanModel extends Model
{
    protected $table            = 'tb_aturan_peminjaman';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['batas_hari_pinjam', 'denda_per_hari'];

    // Ambil aturan aktif (baris pertama karena hanya butuh 1 setting)
    public function getAturan()
    {
        return $this->first() ?? ['batas_hari_pinjam' => 7, 'denda_per_hari' => 1000];
    }
}
