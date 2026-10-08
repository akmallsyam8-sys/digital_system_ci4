<?php

namespace App\Models;

use CodeIgniter\Model;

class RaporDigitalModel extends Model
{
    protected $table = 'tb_rapor_digital';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_siswa', 'id_kelas', 'semester', 'tahun_ajaran', 'data_nilai_json', 'catatan_wali_kelas'];

    public function saveRecord(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }
        return (bool) $this->insert($data);
    }
}
