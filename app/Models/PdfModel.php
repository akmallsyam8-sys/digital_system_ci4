<?php

namespace App\Models;

use CodeIgniter\Model;

class PdfModel extends Model
{
    protected $table = 'tb_pdf';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'judul',
        'kategori_id',
        'deskripsi',
        'file_pdf',
        'ukuran_file',
    ];

    public function getFiltered(string $keyword = '', int $kategori = 0): array
    {
        $builder = $this->builder();
        $builder->select('tb_pdf.*, tb_kategori_pdf.nama_kategori');
        $builder->join('tb_kategori_pdf', 'tb_pdf.kategori_id = tb_kategori_pdf.id', 'left');

        if ($keyword !== '') {
            $builder->like('tb_pdf.judul', $keyword);
        }
        if ($kategori > 0) {
            $builder->where('tb_pdf.kategori_id', $kategori);
        }

        $builder->orderBy('tb_pdf.id', 'DESC');

        return $builder->get()->getResultArray();
    }

    public function savePdf(int $id, array $data): bool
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
