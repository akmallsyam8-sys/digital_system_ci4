<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'tb_admin';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username',
        'password',
        'nama',
        'gambar'
    ];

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

    public function saveAdmin(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }

        return (bool) $this->insert($data);
    }

    public function deleteById(int $id): bool
    {
        return (bool) $this->delete($id);
    }
}
