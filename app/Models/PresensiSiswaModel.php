<?php

namespace App\Models;

use CodeIgniter\Model;

class PresensiSiswaModel extends Model
{
    protected $table = 'tb_presensi_siswa';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_siswa',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'status',
    ];

    public function getAllSiswa(): array
    {
        return $this->db->table('tb_siswa')
            ->select('tb_siswa.*, k.nama_kelas AS kelas')
            ->join('tb_kelas k', 'k.id = tb_siswa.id_kelas', 'left')
            ->orderBy('k.nama_kelas', 'ASC')
            ->orderBy('tb_siswa.nama', 'ASC')
            ->get()->getResultArray();
    }

    public function getByTanggal(string $tanggal): array
    {
        return $this->select('tb_presensi_siswa.*, s.nama, k.nama_kelas AS kelas')
            ->join('tb_siswa s', 'tb_presensi_siswa.id_siswa = s.id')
            ->join('tb_kelas k', 's.id_kelas = k.id', 'left')
            ->where('tb_presensi_siswa.tanggal', $tanggal)
            ->orderBy('tb_presensi_siswa.jam_masuk', 'ASC')
            ->orderBy('s.nama', 'ASC')
            ->findAll();
    }

    public function getPresensiRange(string $start, string $end, $id_tahun_ajaran = null): array
    {
        $builder = $this->where('tanggal >=', $start)
                        ->where('tanggal <=', $end);
        if ($id_tahun_ajaran !== null) {
            $builder->where('id_tahun_ajaran', $id_tahun_ajaran);
        }
        return $builder->findAll();
    }
}
