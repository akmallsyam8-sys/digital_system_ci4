<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanApiModel extends Model
{
    protected $table            = 'tb_pengaturan_api';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields    = [
        'nama_layanan',
        'portal_url',
        'api_url',
        'api_key',
        'is_active',
    ];

    /**
     * Helper to get active payment config (fallback to .env if not found or empty)
     */
    public static function getPaymentConfig(): array
    {
        $default = [
            'portal_url' => env('PAYMENT_PORTAL_URL', 'https://bayaranpesantrennia.akademikynia.com/portal/siswa'),
            'api_url'    => env('PAYMENT_API_URL', 'https://bayaranpesantrennia.akademikynia.com/api/v1'),
            'api_key'    => env('PAYMENT_API_KEY', 'pesantren_pay_api_secret_key_2026'),
            'is_active'  => 1,
            'nama_layanan' => 'Pesantren Pay (Web Pembayaran SPP)',
        ];

        try {
            $db = \Config\Database::connect();
            $row = $db->table('tb_pengaturan_api')->where('id', 1)->get()->getRowArray();
            if ($row) {
                return [
                    'portal_url'   => !empty($row['portal_url']) ? $row['portal_url'] : $default['portal_url'],
                    'api_url'      => !empty($row['api_url']) ? $row['api_url'] : $default['api_url'],
                    'api_key'      => !empty($row['api_key']) ? $row['api_key'] : $default['api_key'],
                    'is_active'    => (int)($row['is_active'] ?? 1),
                    'nama_layanan' => $row['nama_layanan'] ?? $default['nama_layanan'],
                ];
            }
        } catch (\Throwable $e) {
            // In case database isn't reached, fallback silently
        }

        return $default;
    }

    /**
     * Helper to get active SmartPay (Uang Saku) config
     */
    public static function getSmartPayConfig(): array
    {
        $default = [
            'portal_url'   => 'http://localhost:8081/portal/saldo',
            'api_url'      => '',
            'api_key'      => 'smartpay_secret_nia_2026',
            'is_active'    => 1,
            'nama_layanan' => 'SmartPay (Uang Saku & Saldo Jajan)',
        ];

        try {
            $db = \Config\Database::connect();
            $row = $db->table('tb_pengaturan_api')->where('id', 2)->get()->getRowArray();
            if ($row) {
                return [
                    'portal_url'   => !empty($row['portal_url']) ? $row['portal_url'] : $default['portal_url'],
                    'api_url'      => !empty($row['api_url']) ? $row['api_url'] : $default['api_url'],
                    'api_key'      => !empty($row['api_key']) ? $row['api_key'] : $default['api_key'],
                    'is_active'    => (int)($row['is_active'] ?? 1),
                    'nama_layanan' => $row['nama_layanan'] ?? $default['nama_layanan'],
                ];
            }
        } catch (\Throwable $e) {
            // Fallback silently
        }

        return $default;
    }
}

