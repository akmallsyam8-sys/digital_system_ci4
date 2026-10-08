<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
    protected $table = 'tb_guru';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nip',
        'nama',
        'password',
        'uid_kartu',
        'gambar',
    ];

    public function getFiltered(string $keyword = ''): array
    {
        $builder = $this->builder();
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('nama', $keyword)
                ->orLike('nip', $keyword)
                ->orLike('uid_kartu', $keyword)
                ->groupEnd();
        }
        $builder->orderBy('id', 'DESC');

        return $builder->get()->getResultArray();
    }

    public function saveGuru(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }

        return (bool) $this->insert($data);
    }

    public function deleteById(int $id): bool
    {
        // Hapus log presensi guru secara otomatis (Cascade)
        $db = \Config\Database::connect();
        $db->table('tb_presensi_guru')->where('id_guru', $id)->delete();

        return (bool) $this->delete($id);
    }

    public function findById(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }
        return $this->find($id);
    }

    public function nipExistsExcept(string $nip, int $excludeId): bool
    {
        return $this->where('nip', $nip)
            ->where('id !=', $excludeId)
            ->countAllResults() > 0;
    }
}
