<?php

namespace App\Models;

use CodeIgniter\Model;

class MateriBelajarModel extends Model
{
    protected $table = 'tb_materi_belajar';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_jadwal', 'judul', 'deskripsi', 'file_lampiran', 'tanggal_dibuat'];

    public function saveRecord(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }
        return (bool) $this->insert($data);
    }
}
