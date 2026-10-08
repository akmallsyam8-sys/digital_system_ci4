<?php

namespace App\Controllers\Pendidikan;

use CodeIgniter\HTTP\ResponseInterface;
use App\Models\SiswaModel;
use App\Models\KelasModel;
use App\Models\ProgramModel;

class NaikKelas extends \App\Controllers\Pendidikan
{
    public function index()
    {
        if ($redirect = $this->requirePendidikan()) {
            return $redirect;
        }

        $kelasModel = new KelasModel();
        $programModel = new ProgramModel();

        $data = [
            'kelas' => $kelasModel->findAll(),
            'program' => $programModel->findAll()
        ];

        return view('pendidikan/naik_kelas', $data);
    }

    public function data()
    {
        if ($redirect = $this->requirePendidikan()) {
            return $redirect;
        }

        $id_kelas = $this->request->getGet('id_kelas');
        $id_program = $this->request->getGet('id_program') ?? '';

        $siswaModel = new SiswaModel();
        // Cukup gunakan getFiltered dengan keyword kosong, filter berdasar kelas asal
        $siswa = $siswaModel->getFiltered('', $id_kelas, $id_program);

        return $this->response->setJSON(['data' => $siswa]);
    }

    public function proses()
    {
        if ($redirect = $this->requirePendidikan()) {
            return $redirect;
        }

        $id_siswa_list = $this->request->getPost('id_siswa'); // array
        $id_kelas_tujuan = (int) $this->request->getPost('id_kelas_tujuan');

        if (empty($id_siswa_list) || !is_array($id_siswa_list)) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Tidak ada siswa yang dipilih.'
            ]);
        }

        // 0 biasanya untuk Lulus / Alumni
        if ($id_kelas_tujuan !== 0) {
            $kelasModel = new KelasModel();
            $kelas = $kelasModel->find($id_kelas_tujuan);
            if (!$kelas) {
                return $this->response->setJSON([
                    'ok' => false,
                    'message' => 'Kelas tujuan tidak ditemukan.'
                ]);
            }
        }

        $siswaModel = new SiswaModel();
        $success = $siswaModel->updateKelasBatch($id_siswa_list, $id_kelas_tujuan);

        if ($success) {
            return $this->response->setJSON([
                'ok' => true,
                'message' => 'Berhasil memindahkan siswa terpilih.'
            ]);
        } else {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Terjadi kesalahan saat mengupdate data.'
            ]);
        }
    }
}
