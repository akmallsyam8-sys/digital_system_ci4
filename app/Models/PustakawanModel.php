<?php

namespace App\Models;

use CodeIgniter\Model;

class PustakawanModel extends Model
{
    protected $table = 'tb_pustakawan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username',
        'password',
        'nama'
    ];
    protected $useTimestamps = true;
    
    public function getFiltered(string $keyword = ''): array
    {
        $builder = $this->builder();
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('nama', $keyword)
                ->orLike('username', $keyword)
                ->groupEnd();
        }
        $builder->orderBy('id', 'DESC');

        return $builder->get()->getResultArray();
    }
}
