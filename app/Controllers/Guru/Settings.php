<?php

namespace App\Controllers\Guru;

use App\Models\GuruModel;

class Settings extends \App\Controllers\Guru
{
    public function index()
    {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }

        $guruModel = new GuruModel();
        $userId = (int) (session('user_id') ?? 0);

        if ($userId <= 0) {
            return view('guru/settings', [
                'guru' => null,
                'error' => 'Silakan login ulang untuk mengakses pengaturan.',
            ]);
        }

        $guru = $guruModel->findById($userId);

        return view('guru/settings', [
            'guru' => $guru,
            'error' => null,
        ]);
    }

    public function save()
    {
        if ($redirect = $this->requireGuru()) {
            return $redirect;
        }

        $guruModel = new GuruModel();
        $userId = (int) (session('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(base_url('guru/settings'))->with('error', 'Silakan login ulang.');
        }

        $nip = trim((string) $this->request->getPost('nip'));
        $password = trim((string) $this->request->getPost('password'));

        if ($nip === '' || $password === '') {
            return redirect()->to(base_url('guru/settings'))->with('error', 'NIP dan Password wajib diisi.');
        }

        if ($guruModel->nipExistsExcept($nip, $userId)) {
            return redirect()->to(base_url('guru/settings'))->with('error', 'NIP sudah digunakan.');
        }

        $guruModel->saveGuru($userId, [
            'nip' => $nip,
            'password' => $password,
        ]);

        return redirect()->to(base_url('guru/settings'))->with('success', 'Data berhasil diperbarui.');
    }
}
