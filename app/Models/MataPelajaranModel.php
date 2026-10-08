<?php

namespace App\Models;

use CodeIgniter\Model;

class MataPelajaranModel extends Model
{
    protected $table = 'tb_mata_pelajaran';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kode_mapel', 'nama_mapel', 'nama_mapel_arab', 'kkm', 'id_program', 'id_bidang_ilmu', 'is_tampil_rapor'];

    public function saveRecord(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }
        return (bool) $this->insert($data);
    }
}
