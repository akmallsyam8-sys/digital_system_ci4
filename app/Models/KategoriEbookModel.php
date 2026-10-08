<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriEbookModel extends Model
{
    protected $table = 'tb_kategori_ebook';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_kategori',
    ];

    public function getAll(): array
    {
        return $this->orderBy('id', 'DESC')->findAll();
    }

    public function saveKategori(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }

        return (bool) $this->insert($data);
    }

    public function deleteById(int $id): bool
    {
        return (bool) $this->delete($id);
    }

    public function countUsedByEbook(int $id): int
    {
        return (int) $this->db->table('tb_ebook')->where('kategori_id', $id)->countAllResults();
    }
}
