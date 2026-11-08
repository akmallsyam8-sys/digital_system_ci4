<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table = 'tb_siswa';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nis',
        'nama',
        'id_kelas',
        'uid_kartu',
        'gambar',
        'password',
        'jenis_kelamin',
        'alamat',
        'tanggal_lahir',
        'id_program',
    ];

    public function getFiltered(string $keyword = '', $id_kelas = '', $id_program = ''): array
    {
        $builder = $this->db->table('tb_siswa')
            ->select('tb_siswa.*, tb_kelas.nama_kelas AS kelas, tb_program.nama_program AS nama_program')
            ->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left')
            ->join('tb_program', 'tb_program.id = tb_siswa.id_program', 'left');
            
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('tb_siswa.nama', $keyword)
                ->orLike('tb_siswa.nis', $keyword)
                ->orLike('tb_kelas.nama_kelas', $keyword)
                ->groupEnd();
        }
        
        if ($id_kelas !== '') {
            $builder->where('tb_siswa.id_kelas', $id_kelas);
        }
        
        if ($id_program !== '') {
            $builder->where('tb_siswa.id_program', $id_program);
        }
        
        $builder->orderBy('tb_siswa.id', 'DESC');

        return $builder->get()->getResultArray();
    }

    public function saveSiswa(int $id, array $data): bool
    {
        if ($id > 0) {
            return (bool) $this->update($id, $data);
        }

        return (bool) $this->insert($data);
    }

    public function deleteById(int $id): bool
    {
        // Hapus log presensi siswa secara otomatis (Cascade)
        $db = \Config\Database::connect();
        $db->table('tb_presensi_siswa')->where('id_siswa', $id)->delete();
        
        return (bool) $this->delete($id);
    }
    public function updateKelasBatch(array $id_siswa, int $id_kelas_baru): bool
    {
        if (empty($id_siswa)) {
            return false;
        }

        $data = [];
        foreach ($id_siswa as $id) {
            $data[] = [
                'id' => $id,
                'id_kelas' => $id_kelas_baru
            ];
        }

        return (bool) $this->updateBatch($data, 'id');
    }
}
