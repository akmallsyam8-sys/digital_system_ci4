<?php

namespace App\Controllers\Admin;

use App\Models\PengaturanApiModel;
use CodeIgniter\HTTP\ResponseInterface;

class PengaturanApi extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $model = new PengaturanApiModel();
        $paymentSettings  = $model->find(1);
        $smartpaySettings = $model->find(2);

        if (!$paymentSettings) {
            $paymentSettings = [
                'id'           => 1,
                'nama_layanan' => 'Pesantren Pay (Web Pembayaran SPP)',
                'portal_url'   => 'https://bayaranpesantrennia.akademikynia.com/portal/siswa',
                'api_url'      => 'https://bayaranpesantrennia.akademikynia.com/api/v1',
                'api_key'      => 'pesantren_pay_api_secret_key_2026',
                'is_active'    => 1,
            ];
            $model->insert($paymentSettings);
        }

        if (!$smartpaySettings) {
            $smartpaySettings = [
                'id'           => 2,
                'nama_layanan' => 'SmartPay (Uang Saku & Saldo Jajan)',
                'portal_url'   => 'http://localhost/belanja_rfid_limit_transfer_tokokhusus/public/portal/saldo',
                'api_url'      => '',
                'api_key'      => '',
                'is_active'    => 1,
            ];
            $model->insert($smartpaySettings);
        }

        return view('admin/pengaturan_api', [
            'paymentSettings'  => $paymentSettings,
            'smartpaySettings' => $smartpaySettings,
            'title'            => 'Pengaturan Integrasi API'
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $this->response->setJSON([
                'ok'      => false,
                'message' => 'Sesi berakhir atau tidak memiliki akses Admin.'
            ]);
        }

        $id          = (int)($this->request->getPost('id') ?? 1);
        $namaLayanan = trim($this->request->getPost('nama_layanan') ?? '');
        $portalUrl   = trim($this->request->getPost('portal_url') ?? '');
        $apiUrl      = trim($this->request->getPost('api_url') ?? '');
        $apiKey      = trim($this->request->getPost('api_key') ?? '');
        $isActive    = $this->request->getPost('is_active') ? 1 : 0;

        if (empty($namaLayanan)) {
            return $this->response->setJSON([
                'ok'      => false,
                'message' => 'Nama layanan integrasi wajib diisi.'
            ]);
        }

        if (empty($portalUrl)) {
            return $this->response->setJSON([
                'ok'      => false,
                'message' => 'URL Portal Siswa wajib diisi.'
            ]);
        }

        if (!filter_var($portalUrl, FILTER_VALIDATE_URL)) {
            return $this->response->setJSON([
                'ok'      => false,
                'message' => 'Format URL Portal Siswa tidak valid. Harap sertakan protokol seperti http:// atau https://'
            ]);
        }

        if (!empty($apiUrl) && !filter_var($apiUrl, FILTER_VALIDATE_URL)) {
            return $this->response->setJSON([
                'ok'      => false,
                'message' => 'Format URL API Endpoint tidak valid. Harap sertakan protokol seperti http:// atau https://'
            ]);
        }

        $data = [
            'nama_layanan' => $namaLayanan,
            'portal_url'   => rtrim($portalUrl, '/'),
            'api_url'      => !empty($apiUrl) ? rtrim($apiUrl, '/') : '',
            'api_key'      => $apiKey,
            'is_active'    => $isActive,
        ];

        $model = new PengaturanApiModel();
        $existing = $model->find($id);

        if ($existing) {
            $model->update($id, $data);
        } else {
            $data['id'] = $id;
            $model->insert($data);
        }

        return $this->response->setJSON([
            'ok'      => true,
            'message' => 'Pengaturan ' . esc($namaLayanan) . ' berhasil diperbarui!'
        ]);
    }
}
