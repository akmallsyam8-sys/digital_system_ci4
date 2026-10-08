<?php

namespace App\Models;

use CodeIgniter\Model;

class PenugasanUjianModel extends Model
{
    protected $table            = 'tb_penugasan_ujian';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_guru', 'id_kelas', 'id_mapel', 'tahun_ajaran', 'semester'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getPenugasan()
    {
        return $this->select('tb_penugasan_ujian.*, tb_guru.nama as nama_guru, tb_kelas.nama_kelas, tb_mata_pelajaran.nama_mapel')
                    ->join('tb_guru', 'tb_guru.id = tb_penugasan_ujian.id_guru')
                    ->join('tb_kelas', 'tb_kelas.id = tb_penugasan_ujian.id_kelas')
                    ->join('tb_mata_pelajaran', 'tb_mata_pelajaran.id = tb_penugasan_ujian.id_mapel')
                    ->orderBy('tb_penugasan_ujian.id', 'DESC')
                    ->findAll();
    }
}
