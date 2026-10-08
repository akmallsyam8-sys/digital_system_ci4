<?php

namespace App\Models;

use CodeIgniter\Model;

class PengumpulanTugasModel extends Model
{
    protected $table = 'tb_pengumpulan_tugas';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_tugas', 'id_siswa', 'file_jawaban', 'waktu_kumpul', 'nilai'];

    public function saveRecord(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }
        return (bool) $this->insert($data);
    }
}
