<?php

namespace App\Controllers\GuruBK;

use App\Controllers\BaseController;
use App\Models\AgendaIbadahModel;

class Agenda extends \App\Controllers\GuruBK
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
            'title' => 'Jadwal Sholat Wajib',
            'agendas' => $this->agendaModel->where('kategori', 'sholat')->findAll()
        ];
        return view('gurubk/agenda/index', $data);
    }

    public function save()
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $id = $this->request->getPost('id');
        $data = [
            'nama_agenda' => $this->request->getPost('nama_agenda'),
            'jam_mulai' => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
            'kategori' => 'sholat',
            'frekuensi' => 'harian'
        ];

        if ($id) {
            $this->agendaModel->update($id, $data);
            session()->setFlashdata('success', 'Agenda berhasil diperbarui.');
        } else {
            $this->agendaModel->insert($data);
            session()->setFlashdata('success', 'Agenda berhasil ditambahkan.');
        }

        return redirect()->to(base_url('gurubk/agenda'));
    }

    public function delete($id)
    {
        if ($redirect = $this->requireGuruBK()) { return $redirect; }

        $this->agendaModel->delete($id);
        session()->setFlashdata('success', 'Agenda berhasil dihapus.');
        return redirect()->to(base_url('gurubk/agenda'));
    }
}
