<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanPresensiModel extends Model
{
    protected $table = 'tb_pengaturan_presensi';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'jam_masuk',
        'jam_pulang',
        'jam_reset',
        'last_reset_date',
        'poin_terlambat',
        'poin_bolos',
        'poin_alpa',
        'poin_alpa_sholat',
        'poin_alpa_kegiatan',
        'poin_alpa_pelajaran',
        'is_mesin_pelajaran_active',
        'is_mesin_akademik_active',
        'is_mesin_sholat_active',
        'is_mesin_kegiatan_active',
        'default_absensi_pelajaran'
    ];
    protected $useTimestamps = true;
    
    public function getPengaturan(): array
    {
        $pengaturan = $this->first();
        if (!$pengaturan) {
            return [
                'jam_masuk' => '07:00:00',
                'jam_pulang' => '15:00:00'
            ];
        }
        return $pengaturan;
    }
}
