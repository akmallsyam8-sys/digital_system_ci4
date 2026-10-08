<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgramModel extends Model
{
    protected $table            = 'tb_program';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = ['nama_program'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getFiltered(string $keyword = ''): array
    {
        if ($keyword !== '') {
            $this->like('nama_program', $keyword);
        }
        return $this->orderBy('nama_program', 'ASC')->findAll();
    }

    public function saveProgram(int $id, array $data): bool
    {
        if ($id > 0) {
            return $this->update($id, $data);
        }
        return $this->insert($data, false);
    }

    public function deleteById(int $id): bool
    {
        return $this->delete($id);
    }
}
