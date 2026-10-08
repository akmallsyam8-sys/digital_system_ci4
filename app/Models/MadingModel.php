<?php

namespace App\Models;

use CodeIgniter\Model;

class MadingModel extends Model
{
    protected $table = 'tb_mading';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'judul',
        'gambar',
        'status',
        'created_at',
    ];

    public function getFiltered(string $keyword = '', string $status = ''): array
    {
        $builder = $this->builder();
        if ($keyword !== '') {
            $builder->like('judul', $keyword);
        }
        if ($status !== '') {
            $builder->where('status', $status);
        }
        $builder->orderBy('id', 'DESC');

        return $builder->get()->getResultArray();
    }

    public function saveMading(int $id, array $data): bool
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
