<?php

namespace App\Models;

use CodeIgniter\Model;

class BidangIlmuModel extends Model
{
    protected $table = 'tb_bidang_ilmu';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_bidang'];
}
