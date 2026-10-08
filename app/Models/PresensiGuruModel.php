<?php

namespace App\Models;

use CodeIgniter\Model;

class PresensiGuruModel extends Model
{
    protected $table = 'tb_presensi_guru';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_guru',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'status',
    ];

    public function getByTanggal(string $tanggal): array
    {
        return $this->select('tb_presensi_guru.*, g.nama')
            ->join('tb_guru g', 'tb_presensi_guru.id_guru = g.id')
            ->where('tb_presensi_guru.tanggal', $tanggal)
            ->orderBy('tb_presensi_guru.jam_masuk', 'ASC')
            ->findAll();
    }
}
