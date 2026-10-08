<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriPelanggaranModel extends Model
{
    protected $table            = 'tb_kategori_pelanggaran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_pelanggaran', 'poin'];
}
