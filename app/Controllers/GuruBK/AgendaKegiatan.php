<?php

namespace App\Controllers\GuruBK;

use App\Controllers\BaseController;
use App\Models\AgendaIbadahModel;

class AgendaKegiatan extends \App\Controllers\GuruBK
{
    protected $agendaModel;

    public function __construct()
    {
        $this->agendaModel = new AgendaIbadahModel();
    }

    public function index()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $data = [
            'title' => 'Jadwal Agenda Kegiatan',
            'agendas' => $this->agendaModel->where('kategori', 'kegiatan')->findAll()
        ];
        return view('gurubk/agenda/kegiatan', $data);
    }

    public function save()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $id = $this->request->getPost('id');
        $frekuensi = $this->request->getPost('frekuensi');
        
        $data = [
            'nama_agenda' => $this->request->getPost('nama_agenda'),
            'jam_mulai' => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'kategori' => 'kegiatan',
            'frekuensi' => $frekuensi,
            'hari' => null,
            'tanggal' => null
        ];

        if ($frekuensi === 'mingguan') {
            $data['hari'] = $this->request->getPost('hari');
        } elseif ($frekuensi === 'bulanan' || $frekuensi === 'insidental') {
            $data['tanggal'] = $this->request->getPost('tanggal');
        }

        if ($id) {
            $this->agendaModel->update($id, $data);
            session()->setFlashdata('success', 'Agenda Kegiatan berhasil diperbarui.');
        } else {
            $this->agendaModel->insert($data);
            session()->setFlashdata('success', 'Agenda Kegiatan berhasil ditambahkan.');
        }

        return redirect()->to(base_url('gurubk/agenda_kegiatan'));
    }

    public function delete($id)
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $this->agendaModel->delete($id);
        session()->setFlashdata('success', 'Agenda Kegiatan berhasil dihapus.');
        return redirect()->to(base_url('gurubk/agenda_kegiatan'));
    }
}
