<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanLandingModel extends Model
{
    protected $table            = 'tb_pengaturan_landing';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'hero_title',
        'hero_subtitle',
        'hero_image'
    ];
}
