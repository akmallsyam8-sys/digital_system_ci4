<?php

namespace App\Controllers;

use Config\Database;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function process()
    {
        $session = session();
        $db = Database::connect();

        $username = trim((string) ($this->request->getPost('username') ?? ''));
        $password = (string) ($this->request->getPost('password') ?? '');

        if ($username === '' || $password === '') {
            $session->setFlashdata('error', 'Login gagal! Data tidak valid.');
            return redirect()->to(base_url('login'));
        }

        // Admin
        $admin = $db->query(
            'SELECT * FROM tb_admin WHERE username = ?',
            [$username]
        )->getRowArray();

        if ($admin && $password === ($admin['password'] ?? null)) {
            $session->set([
                'login' => true,
                'id' => $admin['id'] ?? null,
                'user_id' => $admin['id'] ?? null,
                'nama' => $admin['nama'] ?? '',
                'role' => 'admin',
            ]);
            return redirect()->to(base_url('admin/dashboard'));
        }

        // Guru
        $guru = $db->query(
            'SELECT * FROM tb_guru WHERE nip = ?',
            [$username]
        )->getRowArray();

        if ($guru && $password === ($guru['password'] ?? null)) {
            $session->set([
                'login' => true,
                'id' => $guru['id'] ?? null,
                'user_id' => $guru['id'] ?? null,
                'nama' => $guru['nama'] ?? '',
                'role' => 'guru',
            ]);
            return redirect()->to(base_url('guru/dashboard'));
        }

        // Siswa
        $siswa = $db->query(
            'SELECT * FROM tb_siswa WHERE nis = ?',
            [$username]
        )->getRowArray();

        if ($siswa && $password === ($siswa['password'] ?? null)) {
            $session->set([
                'login' => true,
                'id' => $siswa['id'] ?? null,
                'user_id' => $siswa['id'] ?? null,
                'nama' => $siswa['nama'] ?? '',
                'role' => 'siswa',
            ]);
            return redirect()->to(base_url('siswa/dashboard'));
        }

        // Pustakawan (Pegawai Perpustakaan)
        $pustakawan = $db->query(
            'SELECT * FROM tb_pustakawan WHERE username = ?',
            [$username]
        )->getRowArray();

        if ($pustakawan && $password === ($pustakawan['password'] ?? null)) {
            $session->set([
                'login' => true,
                'id' => $pustakawan['id'] ?? null,
                'user_id' => $pustakawan['id'] ?? null,
                'nama' => $pustakawan['nama'] ?? '',
                'role' => 'pustakawan',
            ]);
            return redirect()->to(base_url('pustakawan/dashboard'));
        }

        // Guru BK
        $gurubk = $db->query(
            'SELECT * FROM tb_gurubk WHERE username = ?',
            [$username]
        )->getRowArray();

        if ($gurubk && $password === ($gurubk['password'] ?? null)) {
            $session->set([
                'login' => true,
                'id' => $gurubk['id'] ?? null,
                'user_id' => $gurubk['id'] ?? null,
                'nama' => $gurubk['nama'] ?? '',
                'role' => 'gurubk',
            ]);
            return redirect()->to(base_url('gurubk/dashboard'));
        }

        // Pendidikan
        $pendidikan = $db->query(
            'SELECT * FROM tb_pendidikan WHERE username = ?',
            [$username]
        )->getRowArray();

        if ($pendidikan && $password === ($pendidikan['password'] ?? null)) {
            $session->set([
                'login' => true,
                'id' => $pendidikan['id'] ?? null,
                'user_id' => $pendidikan['id'] ?? null,
                'nama' => $pendidikan['nama'] ?? '',
                'role' => 'pendidikan',
            ]);
            return redirect()->to(base_url('pendidikan/dashboard'));
        }

        // Pengawas
        $pengawas = $db->query(
            'SELECT * FROM tb_pengawas WHERE username = ?',
            [$username]
        )->getRowArray();

        if ($pengawas) {
            $isPasswordValid = false;
            // Cek plain text (seperti admin lainnya) atau verify hash (jika sempat ter-hash)
            if ($password === ($pengawas['password'] ?? null)) {
                $isPasswordValid = true;
            } elseif (password_verify($password, $pengawas['password'] ?? '')) {
                $isPasswordValid = true;
            }

            if ($isPasswordValid) {
                $session->set([
                    'login' => true,
                    'id' => $pengawas['id'] ?? null,
                    'user_id' => $pengawas['id'] ?? null,
                    'nama' => $pengawas['nama'] ?? '',
                    'role' => 'pengawas',
                ]);
                return redirect()->to(base_url('pengawas/dashboard'));
            }
        }

        $session->setFlashdata('error', 'Login gagal! Data tidak valid.');
        return redirect()->to(base_url('login'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}
