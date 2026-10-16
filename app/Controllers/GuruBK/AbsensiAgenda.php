<?php

namespace App\Controllers\GuruBK;

use App\Controllers\BaseController;
use App\Models\DispensasiAgendaModel;
use App\Models\AbsensiAgendaModel;
use App\Models\AgendaIbadahModel;
use App\Models\SiswaModel;
use App\Models\PelanggaranSiswaModel;
use App\Models\KategoriPelanggaranModel;

class AbsensiAgenda extends \App\Controllers\GuruBK
{
    protected $dispenModel;
    protected $absensiModel;
    protected $agendaModel;

    public function __construct()
    {
        $this->dispenModel = new DispensasiAgendaModel();
        $this->absensiModel = new AbsensiAgendaModel();
        $this->agendaModel = new AgendaIbadahModel();
    }

    public function dispensasi()
    {
        if ($redirect = $this->requireGuruOrBK()) { return $redirect; }

        $db = \Config\Database::connect();
        $builder = $db->table('tb_siswa');
        $builder->select("tb_siswa.*, tb_kelas.nama_kelas as kelas, 
                          (SELECT id FROM tb_dispensasi_agenda 
                           WHERE tb_dispensasi_agenda.id_siswa = tb_siswa.id 
                           AND tanggal_selesai >= CURDATE() 
                           ORDER BY id DESC LIMIT 1) as active_dispen_id");
        $builder->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left');
        $builder->where('jenis_kelamin', 'P');
        $builder->orderBy('tb_kelas.nama_kelas', 'ASC');
        $builder->orderBy('tb_siswa.nama', 'ASC');
        $siswi = $builder->get()->getResultArray();

        $kelasList = [];
        foreach ($siswi as $s) {
            if ($s['kelas'] && !in_array($s['kelas'], $kelasList)) {
                $kelasList[] = $s['kelas'];
            }
        }
        sort($kelasList);

        $data = [
            'title' => 'Dispensasi Haid',
            'siswi' => $siswi,
            'kelasList' => $kelasList
        ];
        return view('gurubk/absensi_agenda/dispensasi', $data);
    }

    public function saveDispensasiAjax()
    {
        if ($redirect = $this->requireGuruOrBK()) { return $redirect; }

        $id_siswa = $this->request->getPost('id_siswa');
        $status = $this->request->getPost('status'); // 'haid' or 'aktif'
        
        if ($status === 'haid') {
            $tanggal_mulai = $this->request->getPost('tanggal_mulai');
            $tanggal_selesai = $this->request->getPost('tanggal_selesai');
            
            // Ambil ID Guru BK: jika yang input guru biasa, ambil ID pertama dari tb_gurubk agar foreign key tetap aman
            $id_guru_bk = (session()->get('role') === 'gurubk') ? session()->get('id') : 1;
            if (session()->get('role') !== 'gurubk') {
                $db = \Config\Database::connect();
                $firstBK = $db->table('tb_gurubk')->select('id')->orderBy('id', 'ASC')->get(1)->getRowArray();
                if ($firstBK) { $id_guru_bk = $firstBK['id']; }
            }

            $data = [
                'id_siswa' => $id_siswa,
                'tanggal_mulai' => $tanggal_mulai,
                'tanggal_selesai' => $tanggal_selesai,
                'alasan' => 'Haid',
                'id_guru_bk' => $id_guru_bk
            ];
            
            $active = $this->dispenModel->where('id_siswa', $id_siswa)
                                        ->where('tanggal_selesai >=', date('Y-m-d'))
                                        ->first();
            if ($active) {
                $this->dispenModel->update($active['id'], $data);
            } else {
                $this->dispenModel->insert($data);
            }
        } else {
            $this->dispenModel->where('id_siswa', $id_siswa)
                              ->where('tanggal_selesai >=', date('Y-m-d'))
                              ->delete();
        }
        
        return $this->response->setJSON(['ok' => true]);
    }

    public function saveDispensasi()
    {
        if ($redirect = $this->requireGuruOrBK()) { return $redirect; }

        $id = $this->request->getPost('id');

        $id_guru_bk = (session()->get('role') === 'gurubk') ? session()->get('id') : 1;
        if (session()->get('role') !== 'gurubk') {
            $db = \Config\Database::connect();
            $firstBK = $db->table('tb_gurubk')->select('id')->orderBy('id', 'ASC')->get(1)->getRowArray();
            if ($firstBK) { $id_guru_bk = $firstBK['id']; }
        }

        $data = [
            'id_siswa' => $this->request->getPost('id_siswa'),
            'tanggal_mulai' => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            'alasan' => $this->request->getPost('alasan'),
            'id_guru_bk' => $id_guru_bk
        ];

        if ($id) {
            $this->dispenModel->update($id, $data);
            session()->setFlashdata('success', 'Data dispensasi berhasil diperbarui.');
        } else {
            $this->dispenModel->insert($data);
            session()->setFlashdata('success', 'Data dispensasi berhasil ditambahkan.');
        }

        return redirect()->to(base_url('gurubk/absensi-agenda/dispensasi'));
    }

    public function deleteDispensasi($id)
    {
        if ($redirect = $this->requireGuruOrBK()) { return $redirect; }

        $this->dispenModel->delete($id);
        session()->setFlashdata('success', 'Data dispensasi berhasil dihapus.');
        return redirect()->to(base_url('gurubk/absensi-agenda/dispensasi'));
    }

    public function rekapSholat()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }


        $tanggal_mulai = $this->request->getGet('tanggal_mulai') ?? date('Y-m-d');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir') ?? date('Y-m-d');
        $id_agenda = $this->request->getGet('id_agenda');
        $status = $this->request->getGet('status') ?? '';
        $jk = $this->request->getGet('jk') ?? '';
        $kategoriModel = new KategoriPelanggaranModel();

        $data = [
            'title' => 'Rekap Absensi Sholat Wajib',
            'agendas' => $this->agendaModel->where('kategori', 'sholat')->findAll(),
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_akhir' => $tanggal_akhir,
            'id_agenda' => $id_agenda,
            'status' => $status,
            'jk' => $jk,
            'dataSiswa' => [],
            'kategori' => $kategoriModel->findAll(),
            'formAction' => base_url('gurubk/absensi-agenda/rekap-sholat')
        ];

        if ($id_agenda) {
            if ($id_agenda === 'all') {
                $data['dataSiswa'] = $this->absensiModel->getRekapAbsensiAll($tanggal_mulai, $tanggal_akhir, 'sholat', $status, $jk);
            } else {
                $data['dataSiswa'] = $this->absensiModel->getRekapAbsensi($tanggal_mulai, $tanggal_akhir, $id_agenda, $status, $jk);
            }
        }

        return view('gurubk/absensi_agenda/rekap', $data);
    }

    public function rekapKegiatan()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $tanggal_mulai = $this->request->getGet('tanggal_mulai') ?? date('Y-m-d');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir') ?? date('Y-m-d');
        $id_agenda = $this->request->getGet('id_agenda');
        $status = $this->request->getGet('status') ?? '';
        $jk = $this->request->getGet('jk') ?? '';
        $kategoriModel = new KategoriPelanggaranModel();

        $data = [
            'title' => 'Rekap Absensi Agenda Kegiatan',
            'agendas' => $this->agendaModel->where('kategori', 'kegiatan')->findAll(),
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_akhir' => $tanggal_akhir,
            'id_agenda' => $id_agenda,
            'status' => $status,
            'jk' => $jk,
            'dataSiswa' => [],
            'kategori' => $kategoriModel->findAll(),
            'formAction' => base_url('gurubk/absensi-agenda/rekap-kegiatan')
        ];

        if ($id_agenda) {
            if ($id_agenda === 'all') {
                $data['dataSiswa'] = $this->absensiModel->getRekapAbsensiAll($tanggal_mulai, $tanggal_akhir, 'kegiatan', $status, $jk);
            } else {
                $data['dataSiswa'] = $this->absensiModel->getRekapAbsensi($tanggal_mulai, $tanggal_akhir, $id_agenda, $status, $jk);
            }
        }

        return view('gurubk/absensi_agenda/rekap', $data);
    }

    public function prosesPelanggaran()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $id_siswa_list = $this->request->getPost('id_siswa'); // array
        $id_kategori = $this->request->getPost('id_kategori');
        $keterangan = $this->request->getPost('keterangan');

        if (empty($id_siswa_list) || empty($id_kategori)) {
            session()->setFlashdata('error', 'Pilih minimal satu siswa dan kategori pelanggaran.');
            return redirect()->back();
        }

        $db = \Config\Database::connect();
        $tahun_ajaran = get_tahun_aktif();
        $id_tahun_ajaran = $tahun_ajaran ? $tahun_ajaran['id'] : 1;

        $pelanggaranModel = new PelanggaranSiswaModel();
        
        foreach ($id_siswa_list as $id_siswa) {
            $pelanggaranModel->insert([
                'id_siswa' => $id_siswa,
                'id_kategori' => $id_kategori,
                'id_tahun_ajaran' => $id_tahun_ajaran,
                'pelapor_id' => session()->get('id'),
                'pelapor_role' => 'gurubk',
                'tanggal' => date('Y-m-d'),
                'keterangan' => $keterangan
            ]);
        }

        session()->setFlashdata('success', 'Pelanggaran berhasil diproses untuk ' . count($id_siswa_list) . ' siswa.');
        return redirect()->back();
    }
}
