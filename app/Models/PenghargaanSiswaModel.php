<?php

namespace App\Models;

use CodeIgniter\Model;

class PenghargaanSiswaModel extends Model
{
    protected $table            = 'tb_penghargaan_siswa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_siswa', 'id_kategori_penghargaan', 'id_tahun_ajaran', 'keterangan', 'tanggal'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getPenghargaanWithDetails($id_siswa = null, $id_tahun_ajaran = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('tb_penghargaan_siswa.*, tb_kategori_penghargaan.nama_penghargaan, tb_kategori_penghargaan.poin, tb_siswa.nama as nama_siswa, tb_siswa.nis');
        $builder->join('tb_kategori_penghargaan', 'tb_kategori_penghargaan.id = tb_penghargaan_siswa.id_kategori_penghargaan');
        $builder->join('tb_siswa', 'tb_siswa.id = tb_penghargaan_siswa.id_siswa');
        
        if ($id_siswa !== null) {
            $builder->where('tb_penghargaan_siswa.id_siswa', $id_siswa);
        }
        
        if ($id_tahun_ajaran !== null) {
            $builder->where('tb_penghargaan_siswa.id_tahun_ajaran', $id_tahun_ajaran);
        }
        
        $builder->orderBy('tb_penghargaan_siswa.tanggal', 'DESC');
        $builder->orderBy('tb_penghargaan_siswa.id', 'DESC');
        
        return $builder->get()->getResultArray();
    }
}
