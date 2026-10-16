<?php

namespace App\Controllers\Siswa;

class Pembayaran extends \App\Controllers\Siswa
{
    public function index()
    {
        $session = session();

        // 1. Validasi Sesi Login Siswa
        if ($redirect = $this->requireSiswa()) {
            return $redirect;
        }

        $role = $session->get('role') ?? $session->get('level');
        if ($role && strtolower($role) !== 'siswa') {
            return redirect()->to(base_url('login'))->with('error', 'Menu ini hanya dapat diakses oleh akun Siswa.');
        }

        // 2. Ambil NIS Siswa yang sedang login
        $nis = $session->get('nis') ?? $session->get('username');
        if (!$nis && $session->has('id')) {
            $db = \Config\Database::connect();
            $siswaRow = $db->table('tb_siswa')->select('nis')->where('id', $session->get('id'))->get()->getRow();
            if ($siswaRow && !empty($siswaRow->nis)) {
                $nis = $siswaRow->nis;
                $session->set('nis', $nis);
            }
        }

        if (empty($nis)) {
            return redirect()->to(base_url('siswa/dashboard'))->with('error', 'Data NIS siswa tidak ditemukan pada sesi login aktif.');
        }

        // 3. Susun URL Portal Pembayaran
        $portalBase = env('PAYMENT_PORTAL_URL', 'http://localhost:8080/portal/siswa');
        $portalUrl  = rtrim($portalBase, '/') . '/' . urlencode(trim($nis));

        $data = [
            'title'     => 'Kartu SPP & Pembayaran',
            'portalUrl' => $portalUrl,
            'nis'       => $nis,
            'nama'      => $session->get('nama') ?? 'Siswa'
        ];

        return view('siswa/pembayaran/index', $data);
    }
}
