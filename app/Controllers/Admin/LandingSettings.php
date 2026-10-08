<?php

namespace App\Controllers\Admin;

use App\Models\PengaturanLandingModel;
use CodeIgniter\HTTP\ResponseInterface;

class LandingSettings extends \App\Controllers\Admin
{
    public function index()
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $model = new PengaturanLandingModel();
        $settings = $model->first();

        return view('admin/landing_settings', [
            'settings' => $settings
        ]);
    }

    public function save(): ResponseInterface
    {
        if ($redirect = $this->requireAdmin()) {
            return $redirect;
        }

        $model = new PengaturanLandingModel();
        $settings = $model->first();
        $id = $settings ? $settings['id'] : null;

        $title = $this->request->getPost('hero_title');
        $subtitle = $this->request->getPost('hero_subtitle');
        $file = $this->request->getFile('hero_image');

        $data = [
            'hero_title' => $title,
            'hero_subtitle' => $subtitle
        ];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // validate image
            if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'])) {
                return $this->response->setJSON([
                    'ok' => false,
                    'message' => 'Format file tidak didukung. Gunakan JPG, PNG, atau WEBP.'
                ]);
            }
            if ($file->getSize() > 2048000) {
                return $this->response->setJSON([
                    'ok' => false,
                    'message' => 'Ukuran file maksimal 2MB.'
                ]);
            }

            $newName = $file->getRandomName();
            if ($file->move(FCPATH . 'uploads/landing', $newName)) {
                $data['hero_image'] = $newName;
                
                // delete old image if exists
                if ($settings && !empty($settings['hero_image'])) {
                    $oldPath = FCPATH . 'uploads/landing/' . $settings['hero_image'];
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
            } else {
                return $this->response->setJSON([
                    'ok' => false,
                    'message' => 'Gagal mengupload gambar.'
                ]);
            }
        }

        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return $this->response->setJSON([
            'ok' => true,
            'message' => 'Pengaturan Beranda berhasil disimpan!'
        ]);
    }
}
