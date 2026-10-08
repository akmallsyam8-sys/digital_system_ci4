<?php

namespace App\Controllers\Guru;

use App\Models\SiswaModel;
use App\Models\HafalanModel;

class Hafalan extends \App\Controllers\Guru
{
    public function index()
    {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }

        $id_guru = session()->get('id');
        helper('poin');
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 0;

        $db = \Config\Database::connect();
        $kelas = $db->table('tb_kelas')->orderBy('nama_kelas', 'ASC')->get()->getResultArray();
        $program = $db->table('tb_program')->orderBy('nama_program', 'ASC')->get()->getResultArray();

        $data = [
            'title' => 'Input Hafalan Siswa',
            'kelas' => $kelas,
            'program' => $program
        ];

        return view('guru/hafalan/index', $data);
    }

    public function data_siswa()
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        if (!session()->get('id')) {
            return $this->response->setJSON(['data' => []]);
        }

        $keyword = trim((string) $this->request->getGet('keyword'));
        $id_kelas = trim((string) $this->request->getGet('id_kelas'));
        $id_program = trim((string) $this->request->getGet('id_program'));

        $siswaModel = new SiswaModel();
        // Return all students so they are not empty. 
        // We will handle Tahfidz-only restriction on the input view later if needed.
        $rows = $siswaModel->getFiltered($keyword, $id_kelas, $id_program);

        return $this->response->setJSON(['data' => $rows]);
    }

    public function detail($id_siswa)
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        if (!session()->get('id')) {
            return redirect()->to('/login');
        }

        $siswaModel = new SiswaModel();
        $siswa = $siswaModel->select('tb_siswa.*, tb_kelas.nama_kelas, tb_program.nama_program')
                            ->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left')
                            ->join('tb_program', 'tb_program.id = tb_siswa.id_program', 'left')
                            ->where('tb_siswa.id', $id_siswa)
                            ->first();

        if (!$siswa) {
            return redirect()->to('/guru/hafalan')->with('error', 'Siswa tidak ditemukan');
        }

        helper('poin');
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 0;
        
        $hafalanModel = new HafalanModel();
        $hafalan = $hafalanModel->getHafalanSiswa($id_siswa);

        // Fetch jenis hafalan yang ditugaskan ke program siswa ini
        $db = \Config\Database::connect();
        $jenis_hafalan = $db->table('tb_program_hafalan')
                            ->select('tb_jenis_hafalan.*')
                            ->join('tb_jenis_hafalan', 'tb_jenis_hafalan.id = tb_program_hafalan.id_jenis')
                            ->where('tb_program_hafalan.id_program', $siswa['id_program'])
                            ->groupStart()
                                ->where('tb_program_hafalan.id_kelas', 0)
                                ->orWhere('tb_program_hafalan.id_kelas', null)
                                ->orWhere('tb_program_hafalan.id_kelas', $siswa['id_kelas'])
                            ->groupEnd()
                            ->orderBy('tb_jenis_hafalan.id', 'ASC')
                            ->get()->getResultArray();

        // Fetch master juz
        $master_bagian = $db->table('tb_master_bagian')->orderBy('urutan', 'ASC')->get()->getResultArray();

        // Group master_bagian by id_jenis
        $master_bagian_by_jenis = [];
        foreach ($master_bagian as $j) {
            $master_bagian_by_jenis[$j['id_jenis']][] = $j;
        }

        // Calculate progress (satuan_kecil disetor per bagian)
        $progress = [];
        foreach ($hafalan as $h) {
            $j = $h['id_bagian']; 
            if (!isset($progress[$j])) {
                $progress[$j] = 0;
            }
            $progress[$j] += ((int)$h['satuan_akhir'] - (int)$h['satuan_awal'] + 1);
        }

        $data = [
            'title' => 'Setor Hafalan: ' . $siswa['nama'],
            'siswa' => $siswa,
            'hafalan' => $hafalan,
            'jenis_hafalan' => $jenis_hafalan,
            'master_bagian_by_jenis' => $master_bagian_by_jenis,
            'progress' => (object)$progress
        ];

        return view('guru/hafalan/input', $data);
    }

    public function save()
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $id_guru = session()->get('id');
        helper('poin');
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 0;

        if (!$id_guru) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Sesi berakhir']);
        }

        $id_siswa = (int) $this->request->getPost('id_siswa');
        $id_bagian = $this->request->getPost('id_bagian');
        $satuan_awal = (int) $this->request->getPost('satuan_awal');
        $satuan_akhir = (int) $this->request->getPost('satuan_akhir');
        $predikat_nilai = trim((string) $this->request->getPost('predikat_nilai'));
        $tanggal = trim((string) $this->request->getPost('tanggal'));

        if (empty($id_siswa) || empty($id_bagian) || empty($satuan_awal) || empty($satuan_akhir) || empty($predikat_nilai)) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Data wajib (Bagian, Satuan awal-akhir, Predikat) belum diisi']);
        }

        $data = [
            'id_siswa' => $id_siswa,
            'id_guru' => $id_guru,
            'id_tahun_ajaran' => $id_tahun_ajaran,
            'id_bagian' => $id_bagian,
            'satuan_awal' => $satuan_awal,
            'satuan_akhir' => $satuan_akhir,
            'predikat_nilai' => $predikat_nilai,
            'tanggal' => $tanggal ?: date('Y-m-d')
        ];

        $hafalanModel = new HafalanModel();

        // Cek overlap halaman
        $existing = $hafalanModel->where('id_siswa', $id_siswa)
                                 ->where('id_bagian', $id_bagian)
                                 ->findAll();
        foreach ($existing as $e) {
            $e_awal = (int)$e['satuan_awal'];
            $e_akhir = (int)$e['satuan_akhir'];
            if (max($satuan_awal, $e_awal) <= min($satuan_akhir, $e_akhir)) {
                return $this->response->setJSON(['ok' => false, 'message' => 'Halaman yang disetorkan bentrok dengan riwayat hafalan sebelumnya (Hal. ' . $e_awal . ' - ' . $e_akhir . ')']);
            }
        }

        $hafalanModel->insert($data);

        return $this->response->setJSON(['ok' => true, 'message' => 'Data hafalan berhasil disimpan']);
    }
    
    public function delete()
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $id_guru = session()->get('id');
        if (!$id_guru) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Sesi berakhir']);
        }

        $id = (int) $this->request->getPost('id');
        $hafalanModel = new HafalanModel();
        $row = $hafalanModel->find($id);

        if (!$row) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Data tidak ditemukan']);
        }

        // Batasi penghapusan di-bypass agar guru mana pun bisa menghapus (jika diinginkan) atau Admin


        // Cek apakah ada record yang lebih baru (satuan_awal > satuan_akhir milik record yang akan dihapus)
        // Jika ada, tidak boleh dihapus karena akan membuat progress terputus/rancu.
        $hasNewer = $hafalanModel->where('id_siswa', $row['id_siswa'])
                                 ->where('id_bagian', $row['id_bagian'])
                                 ->where('satuan_awal >', $row['satuan_akhir'])
                                 ->countAllResults();

        if ($hasNewer > 0) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Tidak bisa menghapus riwayat ini karena ada riwayat setoran yang lebih baru.']);
        }

        $hafalanModel->delete($id);
        return $this->response->setJSON(['ok' => true, 'message' => 'Data hafalan berhasil dihapus']);
    }

    public function set_mumtaz()
    {
        if ($redirect = $this->requireGuru()) { return $redirect; }

        $id_guru = session()->get('id');
        if (!$id_guru) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Sesi berakhir']);
        }

        $id = (int) $this->request->getPost('id');
        $hafalanModel = new HafalanModel();
        $row = $hafalanModel->find($id);

        if (!$row) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Data tidak ditemukan']);
        }

        // Batasi perubahan predikat di-bypass agar guru mana pun bisa mengubah


        $hafalanModel->update($id, ['predikat_nilai' => 'Mumtaz']);
        return $this->response->setJSON(['ok' => true, 'message' => 'Predikat berhasil diubah menjadi Mumtaz']);
    }
}
