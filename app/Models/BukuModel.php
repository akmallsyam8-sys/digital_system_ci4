<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table = 'tb_buku';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_buku',
        'judul',
        'stok',
        'penulis',
        'tahun',
        'kategori_id',
        'gambar',
        'deskripsi',
    ];

    public function getFiltered(string $keyword = '', int $kategori = 0, string $tahun = ''): array
    {
        $builder = $this->builder();
        $builder->select('tb_buku.*, tb_kategori.nama_kategori');
        $builder->join('tb_kategori', 'tb_buku.kategori_id = tb_kategori.id', 'left');

        if ($keyword !== '') {
            $builder->like('tb_buku.judul', $keyword);
        }
        if ($kategori > 0) {
            $builder->where('tb_buku.kategori_id', $kategori);
        }
        if ($tahun !== '') {
            $builder->where('tb_buku.tahun', $tahun);
        }

        $builder->orderBy('tb_buku.id', 'DESC');

        return $builder->get()->getResultArray();
    }

    public function saveBuku(int $id, array $data): bool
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
}
