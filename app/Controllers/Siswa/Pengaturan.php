<?php

namespace App\Controllers\Siswa;

use Config\Database;

class Pengaturan extends \App\Controllers\Siswa
{
    private function getStudentData(): ?array
    {
        $userId = (int) (session('id') ?? session('user_id') ?? 0);
        if ($userId <= 0) {
            return null;
        }

        $db = Database::connect();
        return $db->table('tb_siswa')
            ->select('tb_siswa.*, tb_kelas.nama_kelas AS kelas, tb_program.nama_program AS nama_program')
            ->join('tb_kelas', 'tb_kelas.id = tb_siswa.id_kelas', 'left')
            ->join('tb_program', 'tb_program.id = tb_siswa.id_program', 'left')
            ->where('tb_siswa.id', $userId)
            ->get()
            ->getRowArray();
    }

    public function index()
    {
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }
        return redirect()->to(base_url('siswa/pengaturan/profil'));
    }

    public function password()
    {
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }

        $siswa = $this->getStudentData();
        if (!$siswa) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login ulang.');
        }

        return view('siswa/pengaturan/password', [
            'siswa' => $siswa,
        ]);
    }

    public function savePassword()
    {
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }

        $siswa = $this->getStudentData();
        if (!$siswa) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login ulang.');
        }

        $passLama = (string) $this->request->getPost('password_lama');
        $passBaru = (string) $this->request->getPost('password_baru');
        $passKonf = (string) $this->request->getPost('konfirmasi_password');

        if ($passLama === '' || $passBaru === '' || $passKonf === '') {
            return redirect()->to(base_url('siswa/pengaturan/password'))->with('error', 'Semua kolom password wajib diisi.');
        }

        // Verifikasi password lama santri
        if ($passLama !== ($siswa['password'] ?? '')) {
            return redirect()->to(base_url('siswa/pengaturan/password'))->with('error', 'Password lama yang Anda masukkan salah!');
        }

        if (strlen($passBaru) < 4) {
            return redirect()->to(base_url('siswa/pengaturan/password'))->with('error', 'Password baru minimal 4 karakter.');
        }

        if ($passBaru !== $passKonf) {
            return redirect()->to(base_url('siswa/pengaturan/password'))->with('error', 'Konfirmasi password baru tidak cocok.');
        }

        $db = Database::connect();
        $db->table('tb_siswa')->where('id', $siswa['id'])->update([
            'password' => $passBaru,
        ]);

        return redirect()->to(base_url('siswa/pengaturan/password'))->with('success', 'Password Anda berhasil diperbarui!');
    }

    public function profil()
    {
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }

        $siswa = $this->getStudentData();
        if (!$siswa) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login ulang.');
        }

        return view('siswa/pengaturan/profil', [
            'siswa' => $siswa,
        ]);
    }

    public function saveProfil()
    {
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }

        $siswa = $this->getStudentData();
        if (!$siswa) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login ulang.');
        }

        $nama = trim((string) $this->request->getPost('nama'));
        $alamat = trim((string) $this->request->getPost('alamat'));
        $tanggalLahir = trim((string) $this->request->getPost('tanggal_lahir'));

        if ($nama === '') {
            return redirect()->to(base_url('siswa/pengaturan/profil'))->with('error', 'Nama lengkap santri tidak boleh kosong.');
        }

        $data = [
            'nama'          => $nama,
            'alamat'        => $alamat !== '' ? $alamat : null,
            'tanggal_lahir' => $tanggalLahir !== '' ? $tanggalLahir : null,
        ];

        // Handle upload foto profil opsional
        $img = $this->request->getFile('gambar');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            // Validasi tipe file
            $mime = $img->getMimeType();
            $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
            if (!in_array($mime, $allowed)) {
                return redirect()->to(base_url('siswa/pengaturan/profil'))->with('error', 'Format foto harus berupa JPG, PNG, atau WEBP.');
            }

            // Batas 2MB
            if ($img->getSize() > 2097152) {
                return redirect()->to(base_url('siswa/pengaturan/profil'))->with('error', 'Ukuran foto maksimal 2MB.');
            }

            $newName = $img->getRandomName();
            $img->move('uploads/siswa', $newName);
            $data['gambar'] = $newName;
        }

        $db = Database::connect();
        $db->table('tb_siswa')->where('id', $siswa['id'])->update($data);

        // Update session nama santri seketika
        session()->set('nama', $nama);

        return redirect()->to(base_url('siswa/pengaturan/profil'))->with('success', 'Data santri berhasil diperbarui!');
    }
}
