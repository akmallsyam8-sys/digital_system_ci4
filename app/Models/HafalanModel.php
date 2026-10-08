<?php

namespace App\Models;

use CodeIgniter\Model;

class HafalanModel extends Model
{
    protected $table = 'tb_hafalan_siswa';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_siswa',
        'id_guru',
        'id_tahun_ajaran',
        'tanggal',
        'id_bagian',
        'satuan_awal',
        'satuan_akhir',
        'predikat_nilai',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getHafalanSiswa($id_siswa)
    {
        return $this->select('tb_hafalan_siswa.*, tb_guru.nama as nama_guru, tb_master_bagian.urutan, tb_master_bagian.nama_bagian, tb_master_bagian.total_satuan_kecil')
                    ->join('tb_guru', 'tb_guru.id = tb_hafalan_siswa.id_guru', 'left')
                    ->join('tb_master_bagian', 'tb_master_bagian.id = tb_hafalan_siswa.id_bagian', 'left')
                    ->where('tb_hafalan_siswa.id_siswa', $id_siswa)
                    ->orderBy('tb_hafalan_siswa.tanggal', 'DESC')
                    ->orderBy('tb_hafalan_siswa.id', 'DESC')
                    ->findAll();
    }
}
