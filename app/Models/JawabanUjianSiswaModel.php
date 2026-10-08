<?php

namespace App\Models;

use CodeIgniter\Model;

class JawabanUjianSiswaModel extends Model
{
    protected $table = 'tb_jawaban_ujian_siswa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_ujian', 'id_siswa', 'id_soal', 'jawaban_dipilih', 'skor'];

    public function saveRecord(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }
        return (bool) $this->insert($data);
    }
}
