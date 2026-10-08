<?php

namespace App\Models;

use CodeIgniter\Model;

class PendidikanModel extends Model
{
    protected $table = 'tb_pendidikan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username',
        'password',
        'nama',
        'gambar'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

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

    public function savePendidikan(int $id, array $data): bool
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
