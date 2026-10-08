<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruBKModel extends Model
{
    protected $table = 'tb_gurubk';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username',
        'password',
        'nama'
    ];
    protected $useTimestamps = true;
    
    public function getFiltered(string $keyword = ''): array
    {
        if ($keyword !== '') {
            $this->groupStart()
                 ->like('nama', $keyword)
                 ->orLike('username', $keyword)
                 ->groupEnd();
        }
        return $this->orderBy('id', 'DESC')->findAll();
    }
}
