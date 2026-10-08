<?php

namespace App\Models;

use CodeIgniter\Model;

class EbookModel extends Model
{
    protected $table = 'tb_ebook';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'judul',
        'penulis',
        'tahun',
        'kategori_id',
        'cover',
        'file_pdf',
        'ukuran_file',
    ];

    public function getFiltered(string $keyword = '', int $kategori = 0, string $tahun = ''): array
    {
        $builder = $this->builder();
        $builder->select('tb_ebook.*, tb_kategori_ebook.nama_kategori');
        $builder->join('tb_kategori_ebook', 'tb_ebook.kategori_id = tb_kategori_ebook.id', 'left');

        if ($keyword !== '') {
            $builder->like('tb_ebook.judul', $keyword);
        }
        if ($kategori > 0) {
            $builder->where('tb_ebook.kategori_id', $kategori);
        }
        if ($tahun !== '') {
            $builder->where('tb_ebook.tahun', $tahun);
        }

        $builder->orderBy('tb_ebook.id', 'DESC');

        return $builder->get()->getResultArray();
    }

    public function saveEbook(int $id, array $data): bool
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
