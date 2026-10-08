<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanRaporModel extends Model
{
    protected $table = 'tb_pengaturan_rapor';
    protected $primaryKey = 'id';
    protected $allowedFields = ['bobot_kuis', 'bobot_uas', 'bobot_poin', 'kop_ijasah'];

    public function getPengaturan()
    {
        $setting = $this->first();
        if (!$setting) {
            $this->insert(['bobot_kuis' => 15, 'bobot_uas' => 75, 'bobot_poin' => 10]);
            return $this->first();
        }
        return $setting;
    }
}
