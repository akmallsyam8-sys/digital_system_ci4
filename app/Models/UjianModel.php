<?php

namespace App\Models;

use CodeIgniter\Model;

class UjianModel extends Model
{
    protected $table = 'tb_ujian';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_jadwal', 'judul', 'jenis_ujian', 'waktu_mulai', 'waktu_selesai', 'durasi_menit'];

    public function saveRecord(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }
        return (bool) $this->insert($data);
    }
}
