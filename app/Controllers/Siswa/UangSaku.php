<?php

namespace App\Controllers\Siswa;

class UangSaku extends \App\Controllers\Siswa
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

        // 3. Ambil Konfigurasi Dinamis SmartPay dari Database (tb_pengaturan_api ID 2)
        $config     = \App\Models\PengaturanApiModel::getSmartPayConfig();
        $isActive   = !empty($config['is_active']);
        $portalBase = rtrim($config['portal_url'], '/');
        $secretKey  = !empty($config['api_key']) ? $config['api_key'] : 'smartpay_secret_nia_2026';

        // 4. Buat Token Tanda Tangan Keamanan (HMAC-SHA256) Anti-Intip & Anti-IDOR
        $time       = time();
        $token      = hash_hmac('sha256', trim($nis) . '|' . $time, $secretKey);
        
        // Buat URL tujuan berstempel token: http://.../portal/saldo/{NIS}?time=...&token=...
        $portalUrl  = $portalBase . '/' . urlencode(trim($nis)) . '?time=' . $time . '&token=' . $token;

        $data = [
            'title'       => 'Dompet Uang Saku & Saldo Jajan',
            'portalUrl'   => $portalUrl,
            'nis'         => $nis,
            'nama'        => $session->get('nama') ?? 'Siswa',
            'isActive'    => $isActive,
            'namaLayanan' => $config['nama_layanan'] ?? 'SmartPay',
        ];

        return view('siswa/uang_saku/index', $data);
    }
}
