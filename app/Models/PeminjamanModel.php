<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table = 'tb_peminjaman';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_siswa',
        'id_buku',
        'tanggal_pinjam',
        'tanggal_kembali_rencana',
        'tanggal_kembali_aktual',
        'status',
        'denda',
    ];

    public function getActiveLoans(): array
    {
        return $this->select('tb_peminjaman.*, s.nama as nama_siswa, b.judul as judul_buku, b.kode_buku')
            ->join('tb_siswa s', 'tb_peminjaman.id_siswa = s.id')
            ->join('tb_buku b', 'tb_peminjaman.id_buku = b.id')
            ->where('tb_peminjaman.status', 'dipinjam')
            ->orderBy('tb_peminjaman.tanggal_pinjam', 'DESC')
            ->findAll();
    }

    public function getHistory($startDate = null, $endDate = null): array
    {
        $builder = $this->select('tb_peminjaman.*, s.nama as nama_siswa, b.judul as judul_buku, b.kode_buku')
            ->join('tb_siswa s', 'tb_peminjaman.id_siswa = s.id')
            ->join('tb_buku b', 'tb_peminjaman.id_buku = b.id');
            
        if ($startDate) {
            $builder->where('tb_peminjaman.tanggal_pinjam >=', $startDate);
        }
        if ($endDate) {
            $builder->where('tb_peminjaman.tanggal_pinjam <=', $endDate);
        }
            
        return $builder->orderBy('tb_peminjaman.id', 'DESC')->findAll();
    }
}
