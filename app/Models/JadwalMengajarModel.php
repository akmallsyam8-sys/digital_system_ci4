<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalMengajarModel extends Model
{
    protected $table = 'tb_jadwal_mengajar';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_guru', 'id_mapel', 'id_kelas', 'hari', 'jam_mulai', 'jam_selesai'];

    public function saveRecord(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }
        return (bool) $this->insert($data);
    }
}
