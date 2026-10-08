<?php

namespace App\Models;

use CodeIgniter\Model;

class AgendaIbadahModel extends Model
{
    protected $table            = 'tb_agenda_ibadah';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_agenda',
        'kategori',
        'frekuensi',
        'hari',
        'tanggal',
        'jam_mulai',
        'jam_selesai'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getActiveAgenda($time)
    {
        return $this->where('kategori', 'sholat')
                    ->where('jam_mulai <=', $time)
                    ->where('jam_selesai >=', $time)
                    ->first();
    }

    public function getActiveKegiatan($time, $day, $date)
    {
        return $this->where('kategori', 'kegiatan')
                    ->where('jam_mulai <=', $time)
                    ->where('jam_selesai >=', $time)
                    ->groupStart()
                        ->where('frekuensi', 'harian')
                        ->orGroupStart()
                            ->where('frekuensi', 'mingguan')
                            ->where('hari', $day)
                        ->groupEnd()
                        ->orGroupStart()
                            ->where('frekuensi', 'bulanan')
                            ->where('DAY(tanggal)', date('d', strtotime($date)))
                        ->groupEnd()
                        ->orGroupStart()
                            ->where('frekuensi', 'insidental')
                            ->where('tanggal', $date)
                        ->groupEnd()
                    ->groupEnd()
                    ->first();
    }
}
