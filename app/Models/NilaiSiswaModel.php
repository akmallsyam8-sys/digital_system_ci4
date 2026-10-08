<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiSiswaModel extends Model
{
    protected $table            = 'tb_nilai_siswa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_siswa',
        'id_kelas',
        'id_mapel',
        'id_guru',
        'jenis_nilai',
        'nilai',
        'semester',
        'tahun_ajaran'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getNilaiSiswa($id_kelas, $id_mapel, $id_guru = null, $tahun_ajaran = null, $semester = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('tb_nilai_siswa.*, tb_siswa.nama as nama_siswa, tb_siswa.nis');
        $builder->join('tb_siswa', 'tb_siswa.id = tb_nilai_siswa.id_siswa');
        $builder->where('tb_nilai_siswa.id_kelas', $id_kelas);
        $builder->where('tb_nilai_siswa.id_mapel', $id_mapel);
        if ($id_guru !== null) {
            $builder->where('tb_nilai_siswa.id_guru', $id_guru);
        }
        if ($tahun_ajaran !== null) {
            $builder->where('tb_nilai_siswa.tahun_ajaran', $tahun_ajaran);
        }
        if ($semester !== null) {
            $builder->where('tb_nilai_siswa.semester', $semester);
        }
        return $builder->get()->getResultArray();
    }
}
