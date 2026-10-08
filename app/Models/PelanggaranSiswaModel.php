<?php

namespace App\Models;

use CodeIgniter\Model;

class PelanggaranSiswaModel extends Model
{
    protected $table            = 'tb_pelanggaran_siswa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_siswa', 'id_kategori', 'id_tahun_ajaran', 'pelapor_id', 'pelapor_role', 'tanggal', 'keterangan'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getPelanggaranLengkap($id_siswa = null, $id_tahun_ajaran = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('tb_pelanggaran_siswa.*, tb_siswa.nama as nama_siswa, tb_siswa.nis, tb_kategori_pelanggaran.nama_pelanggaran, tb_kategori_pelanggaran.poin');
        $builder->join('tb_siswa', 'tb_siswa.id = tb_pelanggaran_siswa.id_siswa');
        $builder->join('tb_kategori_pelanggaran', 'tb_kategori_pelanggaran.id = tb_pelanggaran_siswa.id_kategori');
        
        if ($id_siswa) {
            $builder->where('tb_pelanggaran_siswa.id_siswa', $id_siswa);
        }
        if ($id_tahun_ajaran) {
            $builder->where('tb_pelanggaran_siswa.id_tahun_ajaran', $id_tahun_ajaran);
        }
        $builder->orderBy('tb_pelanggaran_siswa.tanggal', 'DESC');
        
        return $builder->get()->getResultArray();
    }
}
