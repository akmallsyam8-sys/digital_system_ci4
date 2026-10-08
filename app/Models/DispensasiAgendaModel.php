<?php

namespace App\Models;

use CodeIgniter\Model;

class DispensasiAgendaModel extends Model
{
    protected $table            = 'tb_dispensasi_agenda';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_siswa',
        'tanggal_mulai',
        'tanggal_selesai',
        'alasan',
        'id_guru_bk'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function checkDispensasi($id_siswa, $tanggal)
    {
        return $this->where('id_siswa', $id_siswa)
                    ->where('tanggal_mulai <=', $tanggal)
                    ->where('tanggal_selesai >=', $tanggal)
                    ->first();
    }

    public function getDispensasiLengkap()
    {
        $builder = $this->db->table($this->table);
        $builder->select('tb_dispensasi_agenda.*, tb_siswa.nama as nama_siswa, tb_siswa.nis, tb_gurubk.nama as nama_guru_bk');
        $builder->join('tb_siswa', 'tb_siswa.id = tb_dispensasi_agenda.id_siswa');
        $builder->join('tb_gurubk', 'tb_gurubk.id = tb_dispensasi_agenda.id_guru_bk');
        $builder->orderBy('tb_dispensasi_agenda.id', 'DESC');
        
        return $builder->get()->getResultArray();
    }
}
