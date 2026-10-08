<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table = 'tb_kelas';
    protected $primaryKey = 'id';
    protected $allowedFields = ['tingkat', 'nama_kelas', 'id_wali_kelas', 'id_program'];

    public function saveRecord(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }
        return (bool) $this->insert($data);
    }
}
