<?php

namespace App\Models;

use CodeIgniter\Model;

class TugasModel extends Model
{
    protected $table = 'tb_tugas';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_jadwal', 'judul_tugas', 'deskripsi', 'batas_waktu', 'file_lampiran', 'jenis_pengumpulan'];

    public function saveRecord(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }
        return (bool) $this->insert($data);
    }
}
